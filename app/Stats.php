<?php
namespace App;

/**
 * Indicateurs du tableau de bord, calculés à partir des commandes réglées.
 */
class Stats{

    const PAID = "c.statut IN ('payee', 'expediee', 'livree')";

    private static function db(){
        return App::getDatabase();
    }

    /**
     * Chiffre d'affaires, commandes et panier moyen sur les $days derniers jours,
     * comparés à la période précédente de même durée.
     */
    public static function kpis($days = 30){
        $sql = "SELECT
                COALESCE(SUM(CASE WHEN c.date_reg >= DATE_SUB(NOW(), INTERVAL ? DAY) THEN c.montant_reg END), 0) AS ca,
                COALESCE(SUM(CASE WHEN c.date_reg < DATE_SUB(NOW(), INTERVAL ? DAY)
                    AND c.date_reg >= DATE_SUB(NOW(), INTERVAL ? DAY) THEN c.montant_reg END), 0) AS ca_prec,
                COUNT(CASE WHEN c.date_reg >= DATE_SUB(NOW(), INTERVAL ? DAY) THEN 1 END) AS commandes,
                COUNT(CASE WHEN c.date_reg < DATE_SUB(NOW(), INTERVAL ? DAY)
                    AND c.date_reg >= DATE_SUB(NOW(), INTERVAL ? DAY) THEN 1 END) AS commandes_prec
            FROM commandes c WHERE ".self::PAID;
        $r = self::db()->prepare($sql, [$days, $days, $days * 2, $days, $days, $days * 2], null, true);

        $clients = self::db()->prepare("SELECT
                COUNT(*) AS total,
                COUNT(CASE WHEN date_inscription >= DATE_SUB(NOW(), INTERVAL ? DAY) THEN 1 END) AS nouveaux
            FROM clients", [$days], null, true);

        $pending = self::db()->query("SELECT COUNT(*) AS n FROM commandes WHERE statut IN ('en_attente', 'payee')", null, true);

        $ca = (float) $r->ca;
        $caPrec = (float) $r->ca_prec;
        $panier = $r->commandes ? $ca / $r->commandes : 0;
        $panierPrec = $r->commandes_prec ? $caPrec / $r->commandes_prec : 0;

        return [
            'ca' => $ca,
            'ca_evolution' => self::evolution($ca, $caPrec),
            'commandes' => (int) $r->commandes,
            'commandes_evolution' => self::evolution($r->commandes, $r->commandes_prec),
            'panier_moyen' => $panier,
            'panier_evolution' => self::evolution($panier, $panierPrec),
            'clients' => (int) $clients->total,
            'nouveaux_clients' => (int) $clients->nouveaux,
            'a_traiter' => (int) $pending->n,
        ];
    }

    private static function evolution($now, $before){
        if((float) $before == 0){
            return null;
        }
        return round(($now - $before) / $before * 100, 1);
    }

    /**
     * Chiffre d'affaires et nombre de commandes par mois, sur les 12 derniers mois (mois vides inclus).
     */
    public static function revenueByMonth($months = 12){
        $rows = self::db()->prepare("SELECT DATE_FORMAT(c.date_reg, '%Y-%m') AS mois,
                SUM(c.montant_reg) AS ca, COUNT(*) AS commandes
            FROM commandes c
            WHERE ".self::PAID." AND c.date_reg >= DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL ? MONTH)
            GROUP BY mois", [$months - 1]);
        $byMonth = [];
        foreach($rows as $row){
            $byMonth[$row->mois] = $row;
        }
        $labels = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
        $result = [];
        $start = new \DateTime('first day of this month');
        $start->modify('-'.($months - 1).' months');
        for($i = 0; $i < $months; $i++){
            $key = $start->format('Y-m');
            $result[] = [
                'label' => $labels[(int) $start->format('n') - 1].' '.$start->format('y'),
                'ca' => round((float) ($byMonth[$key]->ca ?? 0), 2),
                'commandes' => (int) ($byMonth[$key]->commandes ?? 0),
            ];
            $start->modify('+1 month');
        }
        return $result;
    }

    /** Produits les plus vendus (quantités et chiffre d'affaires). */
    public static function topProducts($limit = 5){
        return self::db()->query("SELECT pr.id, pr.designation, pr.photo,
                SUM(ct.quantite) AS quantite, SUM(ct.quantite * ct.prix_unitaire) AS ca
            FROM contenir ct
            JOIN commandes c ON c.id = ct.id_commande
            JOIN produits pr ON pr.id = ct.id_produit
            WHERE ".self::PAID."
            GROUP BY pr.id ORDER BY ca DESC LIMIT ".(int) $limit);
    }

    /** Répartition du chiffre d'affaires par catégorie. */
    public static function salesByCategory(){
        return self::db()->query("SELECT cat.titre, SUM(ct.quantite * ct.prix_unitaire) AS ca
            FROM contenir ct
            JOIN commandes c ON c.id = ct.id_commande
            JOIN produits pr ON pr.id = ct.id_produit
            JOIN categories cat ON cat.id = pr.id_categorie
            WHERE ".self::PAID."
            GROUP BY cat.id ORDER BY ca DESC");
    }

    /** Meilleurs pays clients. */
    public static function salesByCountry($limit = 5){
        return self::db()->query("SELECT p.nom AS pays, COUNT(DISTINCT c.id) AS commandes, SUM(c.montant_reg) AS ca
            FROM commandes c
            JOIN clients cli ON cli.id = c.id_client
            JOIN pays p ON p.id = cli.id_pays
            WHERE ".self::PAID."
            GROUP BY p.id ORDER BY ca DESC LIMIT ".(int) $limit);
    }

    /** Nombre de commandes par statut. */
    public static function ordersByStatus(){
        $counts = array_fill_keys(['en_attente', 'payee', 'expediee', 'livree', 'annulee'], 0);
        foreach(self::db()->query("SELECT statut, COUNT(*) AS n FROM commandes GROUP BY statut") as $row){
            $counts[$row->statut] = (int) $row->n;
        }
        return $counts;
    }

    /** Produits en rupture ou presque. */
    public static function lowStock($threshold = 3){
        return self::db()->prepare("SELECT id, designation, stock FROM produits WHERE stock <= ? ORDER BY stock, designation", [$threshold]);
    }
}
