<?php

declare(strict_types=1);

namespace investmap\modules\publications;

use vakata\http\Request as Request;
use vakata\http\Response as Response;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDException;

/**
 * @extends CRUDController<\schema\PublicationsEntity,PublicationsService>
 */
class PublicationsController extends CRUDController
{
    public function getRenew(Request $request): Response
    {
        try {
            $entity = $this->service->read($request->getUrl()->getSegment(2));
            if (!$entity->published) {
                throw new CRUDException('crud.update.notallowed');
            }
        } catch (CRUDException $e) {
            return $this->exceptionResponse($request, $e);
        }
        return (new Response())->setBody(
            $this->render('renew', [
                'entity' => $entity,
                'back' => $request->getUrl()->linkTo(
                    $this->session->get($this->moduleName  . '.index', $this->module->getSlug())
                )
            ])
        );
    }
    public function postRenew(Request $request): Response
    {
        try {
            $entity = $this->service->read($request->getUrl()->getSegment(2));
            if (!$entity->published) {
                throw new CRUDException('crud.update.notallowed');
            }
        } catch (CRUDException $e) {
            return $this->exceptionResponse($request, $e);
        }
        $this->service->renew($entity);
        return (new Response(303))->withHeader(
            'Location',
            $request->getUrl()->linkTo($this->session->get($this->moduleName  . '.index', $this->module->getSlug()))
        );
    }
}
