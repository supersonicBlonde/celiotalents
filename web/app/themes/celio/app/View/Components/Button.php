<?php

namespace App\View\Components;

use Roots\Acorn\View\Component;

class Button extends Component
{
    public $type;
    public $typeLabel;
    public $label;
    public $target;
    public $url;
    public $enabledIcon;
    public $large;
    public $readMore;
    public $largeblue;
    public $extralarge;

    public $types = [
        'default' => 'text-white-900 bg-white ease-out-quart duration-500 hover:bg-[#00182C] hover:text-white',
        'light' => 'text-blue-500 bg-white-500 ease-out-quart duration-500 hover:bg-[#D5DAC8]',
        'secondary' => 'text-white-500 bg-white-500/20 border border-white-500 backdrop-blur ease-out-quart duration-500 hover:bg-white-500/40',
        'readMore' => 'w-full border border border-black justify-center',
        'black' => 'text-white bg-black ease-out-quart duration-500',
    ];

    /**
     * Create the component instance.
     *
     * @param  string  $type
     * @param  string  $label
     * @return void
     */
    public function __construct($type = 'default', $label = null, $target = '_self', $url = null, $enabledIcon = false, $large = false, $extralarge = false, $linkType = 'external', $readMore = false)
    {
        $this->typeLabel = $type;
        $this->type = $this->types[$type] ?? $this->types['default'];
        $this->label = $label;
        $this->target = $target;
        $this->url = $url;
        $this->enabledIcon = $enabledIcon;
        $this->large = $large;
        $this->readMore = $readMore;
        $this->extralarge = $extralarge;
        $this->linkType = $linkType;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return $this->view('components.button');
    }
}
