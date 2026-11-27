<?php
namespace App\Table;

use App\App;

class Commande extends Table{

    protected static $table = "commandes";

    /** Statuts pour lesquels la commande a été réglée. */
    const PAID = ['payee', 'expediee', 'livree'];
    const STATUTS = ['en_attente', 'payee', 'expediee', 'livree', 'annulee'];

    const SELECT = "SELECT cmd.*, cli.prenom, cli.nom, cli.email,
            CONCAT_WS(' ', cli.prenom, cli.nom) AS client,
            (SELECT SUM(ct.quantite * ct.prix_unitaire) FROM contenir ct WHERE ct.id_commande = cmd.id) AS total,
            (SELECT SUM(ct.quantite) FROM contenir ct WHERE ct.id_commande = cmd.id) AS articles
        FROM commandes cmd
        LEFT JOIN clients cli ON cmd.id_client = cli.id";

    public static function getAll(){
        return self::query(self::SELECT." ORDER BY cmd.date_commande DESC");
    }

    public static function find($id){
        return self::query(self::SELECT." WHERE cmd.id = ?", [$id], true);
    }

    /**
     * @param array $f statut, q (n° de commande, nom ou e-mail du client)
     */
    public static function search(array $f){
        $where = [];
        $params = [];
        if(!empty($f['statut']) && in_array($f['statut'], self::STATUTS, true)){
            $where[] = 'cmd.statut = ?';
            $params[] = $f['statut'];
        }
        if(!empty($f['q'])){
            $where[] = "(cmd.id = ? OR CONCAT_WS(' ', cli.prenom, cli.nom) LIKE ? OR cli.email LIKE ?)";
            $like = '%'.$f['q'].'%';
            array_push($params, (int) preg_replace('/\D/', '', $f['q']), $like, $like);
        }
        $sql = self::SELECT.($where ? ' WHERE '.implode(' AND ', $where) : '')." ORDER BY cmd.date_commande DESC";
        return $params ? self::query($sql, $params) : self::query($sql);
    }

    public static function latest($limit = 8){
        return self::query(self::SELECT." ORDER BY cmd.date_commande DESC LIMIT ".(int) $limit);
    }

    public static function forClient($clientId){
        return self::query(self::SELECT." WHERE cmd.id_client = ? ORDER BY cmd.date_commande DESC", [$clientId]);
    }

    /** Lignes de la commande avec les informations produit. */
    public static function lines($id){
        return App::getDatabase()->prepare(
            "SELECT ct.*, ct.quantite * ct.prix_unitaire AS sous_total, pr.designation, pr.photo, pr.id AS id_produit
            FROM contenir ct JOIN produits pr ON pr.id = ct.id_produit
            WHERE ct.id_commande = ? ORDER BY pr.designation",
            [$id]
        );
    }

    /**
     * Crée une commande « en attente de paiement » à partir du panier et réserve le stock.
     * @param array $items [['product' => Produit, 'qty' => int], ...]
     * @return int identifiant de la commande
     * @throws \RuntimeException si le stock est insuffisant
     */
    public static function createFromCart($clientId, array $items, $address){
        return App::getDatabase()->transaction(function($db) use ($clientId, $items, $address){
            $pdo = $db->getPDO();
            $pdo->prepare("INSERT INTO commandes (date_commande, statut, adresse_livraison, id_client) VALUES (NOW(), 'en_attente', ?, ?)")
                ->execute([$address, $clientId]);
            $orderId = (int) $pdo->lastInsertId();

            $stock = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ? AND stock >= ?");
            $line = $pdo->prepare("INSERT INTO contenir (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
            foreach($items as $item){
                $product = $item['product'];
                $stock->execute([$item['qty'], $product->id, $item['qty']]);
                if($stock->rowCount() === 0){
                    throw new \RuntimeException('Stock insuffisant pour « '.$product->designation.' ».');
                }
                $line->execute([$orderId, $product->id, $item['qty'], $product->getPrice()]);
            }
            return $orderId;
        });
    }

    /**
     * Enregistre le paiement d'une commande en attente.
     * @return bool true si la commande vient d'être marquée comme payée
     */
    public static function markPaid($id, $mode, $reference = null){
        $stmt = App::getDatabase()->getPDO()->prepare(
            "UPDATE commandes SET statut = 'payee', date_reg = NOW(), mode_paiement = ?, reference_paiement = ?,
                montant_reg = (SELECT SUM(quantite * prix_unitaire) FROM contenir WHERE id_commande = ?)
            WHERE id = ? AND statut = 'en_attente'"
        );
        $stmt->execute([$mode, $reference, $id, $id]);
        return $stmt->rowCount() > 0;
    }

    public static function setPaymentReference($id, $reference){
        return self::update($id, ['reference_paiement' => $reference]);
    }

    /**
     * Change le statut. Une commande annulée remet ses articles en stock.
     */
    public static function setStatus($id, $statut){
        if(!in_array($statut, self::STATUTS, true)){
            throw new \InvalidArgumentException('Statut inconnu.');
        }
        return App::getDatabase()->transaction(function($db) use ($id, $statut){
            $pdo = $db->getPDO();
            $current = $pdo->prepare("SELECT statut FROM commandes WHERE id = ? FOR UPDATE");
            $current->execute([$id]);
            $before = $current->fetchColumn();
            if($before === false || $before === $statut){
                return false;
            }
            if($statut === 'annulee'){
                $pdo->prepare("UPDATE produits pr JOIN contenir ct ON ct.id_produit = pr.id
                    SET pr.stock = pr.stock + ct.quantite WHERE ct.id_commande = ?")->execute([$id]);
            }elseif($before === 'annulee'){
                $pdo->prepare("UPDATE produits pr JOIN contenir ct ON ct.id_produit = pr.id
                    SET pr.stock = GREATEST(pr.stock - ct.quantite, 0) WHERE ct.id_commande = ?")->execute([$id]);
            }
            $pdo->prepare("UPDATE commandes SET statut = ? WHERE id = ?")->execute([$statut, $id]);
            return true;
        });
    }

    /* ---------- Propriétés calculées ---------- */

    public function getNumber(){
        return order_number($this->id);
    }

    public function getIsPaid(){
        return in_array($this->statut, self::PAID, true);
    }
}
