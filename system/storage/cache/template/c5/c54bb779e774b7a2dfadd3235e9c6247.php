<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* electronic/template/common/success.twig */
class __TwigTemplate_41c3802b2f2c8556040a5dbaec7b9cde extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 1
        echo ($context["header"] ?? null);
        echo "
<div id=\"common-success\">
  <div id=\"breadcrumb\" class=\"section\">
      <!-- container -->
      <div class=\"container\">
        <!-- row -->
        <div class=\"row\">
          <div class=\"col-md-12\">
            <ul class=\"breadcrumb-tree\">
            ";
        // line 10
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["breadcrumbs"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["breadcrumb"]) {
            // line 11
            echo "            <li><a href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["breadcrumb"], "href", [], "any", false, false, false, 11);
            echo "\">";
            echo twig_get_attribute($this->env, $this->source, $context["breadcrumb"], "text", [], "any", false, false, false, 11);
            echo "</a></li>
             ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['breadcrumb'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 13
        echo "            </ul>
          </div>
        </div>
      </div>
    </div>
    ";
        // line 18
        if (($context["content_top"] ?? null)) {
            // line 19
            echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"col-sm-12\">";
            // line 21
            echo ($context["content_top"] ?? null);
            echo "</div>
      </div>
    </div>
    ";
        }
        // line 25
        echo "    <div class=\"section\">
      <div class=\"container\">
        <h3>";
        // line 27
        echo ($context["heading_title"] ?? null);
        echo "</h3>
          ";
        // line 28
        echo ($context["text_message"] ?? null);
        echo "
          <div class=\"buttons\">
            <div class=\"pull-right\"><a href=\"";
        // line 30
        echo ($context["continue"] ?? null);
        echo "\" class=\"btn btn-primary\">";
        echo ($context["button_continue"] ?? null);
        echo "</a></div>
          </div>
        </div> <!-- /end class container -->
    </div><!-- /end section --> 
     ";
        // line 34
        if (($context["content_bottom"] ?? null)) {
            // line 35
            echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"col-sm-12\">";
            // line 37
            echo ($context["content_bottom"] ?? null);
            echo "</div>
      </div>
    </div>
    ";
        }
        // line 41
        echo "<!-- /end id -->
</div>
";
        // line 43
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/common/success.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  123 => 43,  119 => 41,  112 => 37,  108 => 35,  106 => 34,  97 => 30,  92 => 28,  88 => 27,  84 => 25,  77 => 21,  73 => 19,  71 => 18,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/common/success.twig", "");
    }
}
