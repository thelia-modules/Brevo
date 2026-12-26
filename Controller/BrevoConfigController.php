<?php

/*
 * This file is part of the Thelia package.
 * http://www.thelia.net
 *
 * (c) OpenStudio <info@thelia.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/*      Copyright (c) OpenStudio */
/*      email : dev@thelia.net */
/*      web : http://www.thelia.net */

/*      For the full copyright and license information, please view the LICENSE.txt */
/*      file that was distributed with this source code. */

namespace Brevo\Controller;

use Brevo\Api\BrevoClient;
use Brevo\Brevo;
use Brevo\Form\BrevoConfigurationForm;
use Brevo\Services\BrevoApiService;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Thelia\Controller\Admin\BaseAdminController;
use Thelia\Core\Security\AccessManager;
use Thelia\Core\Security\Resource\AdminResources;
use Thelia\Core\Template\ParserContext;
use Thelia\Core\Translation\Translator;
use Thelia\Form\Exception\FormValidationException;
use Thelia\Model\ConfigQuery;
use Thelia\Tools\URL;

/**
 * Class BrevoConfigController.
 *
 * @author Chabreuil Antoine <achabreuil@openstudio.com>
 */
class BrevoConfigController extends BaseAdminController
{
    public function saveAction(Request $request, ParserContext $parserContext, BrevoApiService $brevoApiService)
    {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'Brevo', AccessManager::UPDATE)) {
            return $response;
        }

        $baseForm = $this->createForm(BrevoConfigurationForm::getName());

        try {
            $form = $this->validateForm($baseForm, 'POST');
            $data = $form->getData();

            ConfigQuery::write(Brevo::CONFIG_API_SECRET, $data['api_key']);
            ConfigQuery::write(Brevo::CONFIG_AUTOMATION_KEY, $data['automation_key']);
            ConfigQuery::write(Brevo::CONFIG_NEWSLETTER_ID, $data['newsletter_list']);
            ConfigQuery::write(Brevo::CONFIG_THROW_EXCEPTION_ON_ERROR, (bool) $data['exception_on_errors']);
            ConfigQuery::write(Brevo::BREVO_ATTRIBUTES_MAPPING, $data['attributes_mapping']);
            ConfigQuery::write(Brevo::BREVO_METADATA_MAPPING, $data['metadata_mapping']);

            $brevoApiService->enableEcommerce();

            $this->getSession()->getFlashBag()->add(
                'success',
                Translator::getInstance()->trans('Configuration correctly saved', [], 'brevo.bo.default-twig')
            );

            if ('close' === $request->request->get('save_mode')) {
                return $this->generateRedirect(URL::getInstance()->absoluteUrl('/admin/modules'));
            }
        } catch (\Exception $e) {
            $message = $e instanceof FormValidationException
                ? $this->createStandardFormValidationErrorMessage($e)
                : $e->getMessage();

            $baseForm->setErrorMessage($message);

            $parserContext
                ->setGeneralError($message)
                ->addForm($baseForm)
            ;
        }

        return $this->generateRedirect(URL::getInstance()->absoluteUrl('/admin/module/Brevo'));
    }
}
