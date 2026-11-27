<?php
/**
 * class Form
 * Génère rapidement les champs d'un formulaire à partir d'un tableau ou d'un objet.
 */
class Form{

    /** @var array|object Données utilisées pour pré-remplir les champs */
    protected $data;

    /** @var array Messages d'erreur par champ */
    protected $errors;

    /** @var string Balise entourant chaque champ */
    public $surround = 'p';

    public function __construct($data = [], array $errors = []){
        $this->data = $data ?: [];
        $this->errors = $errors;
    }

    protected function surround($html){
        return "<{$this->surround}>{$html}</{$this->surround}>";
    }

    /**
     * @param string $index Champ dont on veut la valeur
     * @return string|null
     */
    protected function getValue($index){
        if(is_object($this->data)){
            return $this->data->$index ?? null;
        }
        return $this->data[$index] ?? null;
    }

    protected static function escape($value){
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function input($name, $label, $options = []){
        $type = $options['type'] ?? 'text';
        return $this->surround('<input type="'.self::escape($type).'" name="'.self::escape($name).'" value="'.self::escape($this->getValue($name)).'">');
    }

    public function submit(){
        return $this->surround('<button type="submit">Envoyer</button>');
    }
}
