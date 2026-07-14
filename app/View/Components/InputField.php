<?php

namespace App\View\Components;

use Illuminate\View\Component;

class InputField extends Component
{
    public string $name;
    public string $label;
    public string $type;
    public ?string $placeholder;
    public string $cols;
    public bool $required;
    public array $options;
    public string $extraClass;
    public string $extraId;
    public $value;
    public bool $inline;
    public int $rows;
    public bool $preview;
    public ?string $error;

    /**
     * Create a new component instance.
     *
     * @param  string       $name
     * @param  string       $label
     * @param  string       $type
     * @param  string|null  $placeholder
     * @param  string       $cols
     * @param  int          $rows
     * @param  bool         $required
     * @param  array        $options
     * @param  string       $extraClass
     * @param  string       $extraId
     * @param  mixed        $value
     * @param  bool         $inline
     * @param  bool         $preview
     * @param  string|null  $error
     */
    public function __construct(
        string $name,
        string $label,
        string $type = 'text',
        ?string $placeholder = null,
        string $cols = 'col-md-12',
        int $rows = 6,
        bool $required = false,
        array $options = [],
        string $extraClass = '',
        string $extraId = '',
        $value = null,
        bool $inline = false,
        bool $preview = false,
        ?string $error = null
    ) {
        $this->name = $name;
        $this->label = $label;
        $this->type = $type;
        $this->placeholder = $placeholder;
        $this->cols = $cols;
        $this->required = $required;
        $this->options = $options;
        $this->extraClass = $extraClass;
        $this->extraId = $extraId ?: $name;
        $this->value = old($name, $value);
        $this->inline = $inline;
        $this->rows = $rows;
        $this->preview = $preview;
        $this->error = $error;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.input-field');
    }
}
