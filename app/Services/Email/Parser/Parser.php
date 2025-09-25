<?php

namespace App\Services\Email\Parser;

use App\Services\Email\Parser\Handlers\FactoryHandler;

class Parser
{
    const KEY = '@';

    private $factoryHandler;
    private $pattern;

    /**
     * Parser constructor.
     * @param FactoryHandler $factoryHandler
     * @param Pattern $pattern
     */
    public function __construct(FactoryHandler $factoryHandler, Pattern $pattern)
    {
        $this->factoryHandler = $factoryHandler;
        $this->pattern = $pattern;
    }

    /**
     * @param string $template
     * @param ReplaceableDataType $replaceableDataType
     * @return mixed|string
     */
    public function parse(string $template, ReplaceableDataType $replaceableDataType)
    {
        $replacement = $template;

        foreach ($this->pattern->getValues() as $pattern) {

            if (strpos($template, $pattern) === false) continue;

            $handler = $this->factoryHandler->getHandler($pattern);
            $value = $handler->$pattern($replaceableDataType);

            $replacement = str_replace(Parser::KEY . $pattern, $value, $replacement);
        }

        return $replacement;
    }
}