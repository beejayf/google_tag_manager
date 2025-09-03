<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

class Google_Tag_Manager extends Module
{
    public function __construct()
    {
        $this->name = 'google_tag_manager';
        $this->tab = 'front_office_features';
        $this->version = '1.1.0';
        $this->author = 'Björn Foldenauer';
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('Google Tag Manager');
        $this->description = $this->l('Injects GTM snippets into all PrestaShop pages.');
    }

    public function install()
    {
        return parent::install() &&
            $this->registerHook('displayHeader') &&
            $this->registerHook('displayBeforeBodyClosingTag') &&
            Configuration::updateValue('GTM_ID', 'GTM-XXXXXXX');
    }

    public function uninstall()
    {
        return parent::uninstall() &&
            Configuration::deleteByName('GTM_ID');
    }

    public function getContent()
    {
        $output = '';
        if (Tools::isSubmit('submitGTMConfig')) {
            $gtm_id = Tools::getValue('GTM_ID');
            Configuration::updateValue('GTM_ID', $gtm_id);
            $output .= $this->displayConfirmation($this->l('Settings updated'));
        }

        return $output . $this->renderForm();
    }

    protected function renderForm()
    {
        $default_lang = (int)Configuration::get('PS_LANG_DEFAULT');

        $fields_form[0]['form'] = [
            'legend' => ['title' => $this->l('GTM Settings')],
            'input' => [
                [
                    'type' => 'text',
                    'label' => $this->l('Google Tag Manager ID'),
                    'name' => 'GTM_ID',
                    'size' => 20,
                    'required' => true
                ]
            ],
            'submit' => [
                'title' => $this->l('Save'),
                'class' => 'btn btn-default pull-right'
            ]
        ];

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->default_form_language = $default_lang;
        $helper->allow_employee_form_lang = $default_lang;
        $helper->title = $this->displayName;
        $helper->submit_action = 'submitGTMConfig';
        $helper->fields_value['GTM_ID'] = Configuration::get('GTM_ID');

        return $helper->generateForm($fields_form);
    }

    public function hookDisplayHeader($params)
    {
        $this->context->smarty->assign('gtm_id', Configuration::get('GTM_ID'));
        return $this->display(__FILE__, 'views/templates/hook/header.tpl');
    }

    public function hookDisplayBeforeBodyClosingTag($params)
    {
        $this->context->smarty->assign('gtm_id', Configuration::get('GTM_ID'));
        return $this->display(__FILE__, 'views/templates/hook/body.tpl');
    }
}

