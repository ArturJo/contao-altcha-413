<?php
$GLOBALS['TL_DCA']['tl_form']['palettes']['default'].=';{altcha_legend},enable_altcha';
$GLOBALS['TL_DCA']['tl_form']['fields']['enable_altcha']=[
 'label'=>['ALTCHA aktivieren','ALTCHA Anti-Spam Schutz aktivieren.'],
 'inputType'=>'checkbox',
 'eval'=>['tl_class'=>'w50'],
 'sql'=>"char(1) NOT NULL default ''"
];