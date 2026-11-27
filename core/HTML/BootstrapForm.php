<?php
require_once "Form.php";

/**
 * class BootstrapForm
 * Champs de formulaire au format Bootstrap 5, avec affichage des erreurs.
 */
class BootstrapForm extends Form{

    protected function surround($html){
        return "<div class=\"mb-3\">{$html}</div>";
    }

    /**
     * @param string $name
     * @param string $label
     * @param array $options type, required, help, attrs (attributs HTML supplémentaires), value
     */
    public function input($name, $label, $options = []){
        $type = $options['type'] ?? 'text';
        $id = 'f-'.$name;
        $error = $this->errors[$name] ?? null;
        $class = 'form-control'.($error ? ' is-invalid' : '');
        $attrs = $this->attributes($options);
        $value = array_key_exists('value', $options) ? $options['value'] : $this->getValue($name);

        $html = '<label for="'.$id.'" class="form-label">'.self::escape($label).(!empty($options['required']) ? ' <span class="text-danger">*</span>' : '').'</label>';
        if($type === 'textarea'){
            $html .= '<textarea name="'.self::escape($name).'" id="'.$id.'" class="'.$class.'" rows="'.($options['rows'] ?? 4).'"'.$attrs.'>'.self::escape($value).'</textarea>';
        }elseif($type === 'file'){
            $html .= '<input type="file" name="'.self::escape($name).'" id="'.$id.'" class="'.$class.'"'.$attrs.'>';
        }else{
            $html .= '<input type="'.self::escape($type).'" name="'.self::escape($name).'" id="'.$id.'" value="'.self::escape($value).'" class="'.$class.'"'.$attrs.'>';
        }
        return $this->surround($html.$this->feedback($name, $options));
    }

    /**
     * @param array $choices [valeur => libellé]
     */
    public function select($name, $label, $choices, $options = []){
        $id = 'f-'.$name;
        $error = $this->errors[$name] ?? null;
        $current = (string) ($options['value'] ?? $this->getValue($name));
        $html = '<label for="'.$id.'" class="form-label">'.self::escape($label).'</label>';
        $html .= '<select class="form-select'.($error ? ' is-invalid' : '').'" name="'.self::escape($name).'" id="'.$id.'"'.$this->attributes($options).'>';
        if(isset($options['placeholder'])){
            $html .= '<option value="">'.self::escape($options['placeholder']).'</option>';
        }
        foreach($choices as $key => $value){
            $selected = (string) $key === $current ? ' selected' : '';
            $html .= '<option value="'.self::escape($key).'"'.$selected.'>'.self::escape($value).'</option>';
        }
        $html .= '</select>';
        return $this->surround($html.$this->feedback($name, $options));
    }

    public function submit($label = 'Enregistrer'){
        return '<button type="submit" class="btn btn-primary">'.self::escape($label).'</button>';
    }

    private function attributes(array $options){
        $attrs = '';
        if(!empty($options['required'])){
            $attrs .= ' required';
        }
        foreach($options['attrs'] ?? [] as $key => $value){
            $attrs .= ' '.self::escape($key).'="'.self::escape($value).'"';
        }
        return $attrs;
    }

    private function feedback($name, array $options){
        $html = '';
        if(isset($this->errors[$name])){
            $html .= '<div class="invalid-feedback">'.self::escape($this->errors[$name]).'</div>';
        }
        if(isset($options['help'])){
            $html .= '<div class="form-text">'.self::escape($options['help']).'</div>';
        }
        return $html;
    }
}
