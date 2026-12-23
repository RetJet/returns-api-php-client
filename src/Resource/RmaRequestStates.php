<?php

declare(strict_types=1);

namespace RetJetApi\Returns\Resource;

use RetJetApi\Returns\Collection\ResourceCollection;
use RetJetApi\Returns\Model\RmaRequestState;

/**
 * The workflow states configured for the authenticated company.
 *
 * `state` of each entry is the code the `state` filter of RmaRequests::list() takes.
 *
 * @extends AbstractResource<RmaRequestState>
 */
final class RmaRequestStates extends AbstractResource
{
    /**
     * Every state: GET /v1/rma-request-states
     *
     * The endpoint is not paginated and declares no `page` parameter, so none is sent and the
     * one collection returned holds every state.
     *
     * @return ResourceCollection<RmaRequestState>
     */
    public function list(): ResourceCollection
    {
        return ResourceCollection::fromPayload(
            $this->fetch('/v1/rma-request-states'),
            RmaRequestState::class,
        );
    }

    protected function model(): string
    {
        return RmaRequestState::class;
    }

    protected function collectionPath(): string
    {
        return '/v1/rma-request-states';
    }
}
