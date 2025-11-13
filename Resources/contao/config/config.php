<?php
$GLOBALS['TL_HOOKS']['processFormData'][]=[
 'Arturjo\\ContaoAltchaBundle\\Validator\\AltchaValidator','validate'
];
$GLOBALS['TL_HOOKS']['compileFormFields'][]=[
 'Arturjo\\ContaoAltchaBundle\\Validator\\AltchaValidator','injectWidget'
];
