<?php

class __Mustache_276babff6c6f21fca160583bc308d511 extends Mustache_Template
{
    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $buffer = '';

        $value = $this->resolveValue($context->findDot('output.doctype'), $context);
        $buffer .= $indent . ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '<html ';
        $value = $this->resolveValue($context->findDot('output.htmlattributes'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '>
';
        $buffer .= $indent . '<head>
';
        $buffer .= $indent . '    <title>';
        $value = $this->resolveValue($context->findDot('output.page_title'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</title>
';
        $buffer .= $indent . '    <link rel="icon" href="';
        $value = $this->resolveValue($context->findDot('output.favicon'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '    ';
        $value = $this->resolveValue($context->findDot('output.standard_head_html'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '    <meta name="viewport" content="width=device-width, initial-scale=1.0">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Twitter Card data -->
';
        $buffer .= $indent . '    <meta name="twitter:card" content="summary">
';
        $buffer .= $indent . '    <meta name="twitter:site" content="';
        $value = $this->resolveValue($context->find('sitefullname'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '    <meta name="twitter:title" content="';
        $value = $this->resolveValue($context->find('pagetitle'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Open Graph data -->
';
        $buffer .= $indent . '    <meta property="og:title" content="';
        $value = $this->resolveValue($context->find('pagetitle'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '    <meta property="og:type" content="website">
';
        $buffer .= $indent . '    <meta property="og:url" content="';
        $value = $this->resolveValue($context->find('siteurl'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '    <meta name="og:site_name" content="';
        $value = $this->resolveValue($context->find('sitefullname'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Chrome, Firefox OS and Opera on Android topbar color -->
';
        $buffer .= $indent . '    <meta name="theme-color" content="';
        $value = $this->resolveValue($context->find('maincolour'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- Windows Phone topbar color -->
';
        $buffer .= $indent . '    <meta name="msapplication-navbutton-color" content="';
        $value = $this->resolveValue($context->find('maincolour'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <!-- iOS Safari topbar color -->
';
        $buffer .= $indent . '    <meta name="apple-mobile-web-app-status-bar-style" content="';
        $value = $this->resolveValue($context->find('maincolour'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '">
';
        $buffer .= $indent . '</head>';

        return $buffer;
    }
}
