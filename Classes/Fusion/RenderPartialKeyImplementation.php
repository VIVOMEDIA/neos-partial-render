<?php

namespace VIVOMEDIA\PartialRender\Fusion;

use Neos\ContentRepository\Core\Projection\ContentGraph\Node;
use Neos\Flow\Annotations as Flow;
use Neos\Fusion\FusionObjects\AbstractFusionObject;

/**
 * Returns the path to the parent Fusion object
 */
class RenderPartialKeyImplementation extends AbstractFusionObject
{

    /**
     * @Flow\Inject
     * @var \Neos\Cache\Frontend\VariableFrontend
     */
    protected $pathsCache;

    /**
     * @return Node
     */
    protected function getNode()
    {
        return $this->fusionValue('node');
    }

    public function evaluate()
    {
        $path = dirname($this->path, 1);  // Pop last element with "someKey<VIVOMEDIA.PartialRender:RenderPartialKey>"

        $value = [
            'nodeIdentifier' => $this->getNode()->aggregateId->value,
            'renderPath' => $path,
        ];

        $key = sha1(implode(';', $value));

        $this->pathsCache->set(
            $key,
            $value
        );

        return $key;
    }

}