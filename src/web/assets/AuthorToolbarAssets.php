<?php

namespace brammortier\craftauthortoolbar\web\assets;

use craft\web\AssetBundle;
use craft\web\assets\cp\CpAsset;

class AuthorToolbarAssets extends AssetBundle {
    
    public function init(): void {
        $this->sourcePath = "@brammortier/craftauthortoolbar/web/assets/dist";
        
        $this->css = ['index.css'];
        $this->js = ['index.js'];
        
        parent::init();
    }
}