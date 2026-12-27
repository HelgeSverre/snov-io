<?php

namespace HelgeSverre\Snov\Resources;

use HelgeSverre\Snov\Requests\Crm\GetListOfPipelinesRequest;
use HelgeSverre\Snov\Requests\Crm\GetListOfPipelineStagesRequest;
use Saloon\Http\BaseResource;
use Saloon\Http\Response;

class Crm extends BaseResource
{
    /**
     * This method shows a list of all pipelines from the CRM (Deals) section,
     * including the number and total value of deals in each pipeline.
     */
    public function getListOfPipelines(): Response
    {
        return $this->connector->send(new GetListOfPipelinesRequest());
    }

    /**
     * This method shows a list of all stages within a specific pipeline from the CRM
     * (Deals) section.
     */
    public function getListOfPipelineStages(
        string|int $pipelineId,
    ): Response {
        return $this->connector->send(new GetListOfPipelineStagesRequest(
            pipelineId: $pipelineId,
        ));
    }
}
