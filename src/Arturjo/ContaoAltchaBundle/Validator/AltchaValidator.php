<?php
namespace Arturjo\ContaoAltchaBundle\Validator;

use Altcha\Validator;

class AltchaValidator
{
    public function validate($submitted, $form, $files, $labels, $formId)
    {
        if (!$form['enable_altcha']) return;

        if (!isset($submitted['altcha-verification'])) {
            throw new \Exception('ALTCHA verification missing.');
        }

        $verified = Validator::verify($submitted['altcha-verification']);

        if (!$verified) {
            throw new \Exception('ALTCHA verification failed.');
        }
    }

    public function injectWidget(array $arrFields, array $form, $formId)
    {
        if (!$form['enable_altcha']) return $arrFields;

        $tpl = new \FrontendTemplate('form_altcha');
        $html = $tpl->parse();

        $arrFields.append({
            'type': 'html',
            'html': $html,
            'class': 'altcha-wrapper'
        })
        return $arrFields;
    }
}