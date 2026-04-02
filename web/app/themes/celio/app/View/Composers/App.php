<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Data to be passed to view before rendering.
     *
     * @return array
     */
    public function with()
    {
        return [
            'siteName' => $this->siteName(),
            'siteUrl' => $this->siteUrl(),
            'headerColor' => $this->getHeaderColor(),
        ];
    }

    /**
     * Returns the site name.
     *
     * @return string
     */
    public function siteName()
    {
        return get_bloginfo('name', 'display');
    }
    
    public function siteUrl()
    {
        return get_bloginfo('url');
    }

     /**
     * @return string
     */
    public function getHeaderColor()
    {
        return match ($this->view->name()) {
            'tpl-resources' => 'blue',
            'tpl-contact' => 'blue',
            'tpl-references' => 'blue',
            'tpl-search' => 'blue',
            'page' => 'blue',
            '404' => 'blue',
            default => 'white',
        };
    }
}
