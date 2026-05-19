<?php

class __Mustache_060729ba257295cd0c116fd2645d73d9 extends Mustache_Template
{
    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $buffer = '';

        $buffer .= $indent . '<div class="secondary-navigation align-self-center">
';
        if ($partial = $this->mustache->loadPartial('core/moremenu')) {
            $buffer .= $partial->renderInternal($context, $indent . '    ');
        }
        $buffer .= $indent . '</div>
';

        return $buffer;
    }
}
