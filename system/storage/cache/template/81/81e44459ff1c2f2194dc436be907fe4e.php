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

/* electronic/template/account/login.twig */
class __TwigTemplate_833d6532ffa131d385d79a136dd90252 extends Template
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
<div id=\"account-login\">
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
        echo "   <div class=\"section\">
      <div class=\"container\">
      ";
        // line 27
        if (($context["success"] ?? null)) {
            // line 28
            echo "        <div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ";
            echo ($context["success"] ?? null);
            echo "
        <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
        </div>
        ";
        }
        // line 32
        echo "        ";
        if (($context["error_warning"] ?? null)) {
            // line 33
            echo "        <div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ";
            echo ($context["error_warning"] ?? null);
            echo "
        <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>
        </div>
        ";
        }
        // line 37
        echo "        <div class=\"row\">
         <div class=\"col-sm-6\">
          <div class=\"well\">
            <h4>";
        // line 40
        echo ($context["text_new_customer"] ?? null);
        echo "</h4>
            <p><strong>";
        // line 41
        echo ($context["text_register"] ?? null);
        echo "</strong></p>
            <p>";
        // line 42
        echo ($context["text_register_account"] ?? null);
        echo "</p>
            <a href=\"";
        // line 43
        echo ($context["register"] ?? null);
        echo "\" class=\"btn btn-primary\">";
        echo ($context["button_continue"] ?? null);
        echo "</a></div>
          </div>
        <div class=\"col-sm-6\">
          <div class=\"well\">
            <h4>";
        // line 47
        echo ($context["text_returning_customer"] ?? null);
        echo "</h4>
            <p><strong>";
        // line 48
        echo ($context["text_i_am_returning_customer"] ?? null);
        echo "</strong></p>
            <form action=\"";
        // line 49
        echo ($context["action"] ?? null);
        echo "\" method=\"post\" enctype=\"multipart/form-data\">
              <div class=\"form-group\">
                <label class=\"control-label\" for=\"input-email\">";
        // line 51
        echo ($context["entry_email"] ?? null);
        echo "</label>
                <input type=\"text\" name=\"email\" value=\"";
        // line 52
        echo ($context["email"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_email"] ?? null);
        echo "\" id=\"input-email\" class=\"form-control\" />
              </div>
              <div class=\"form-group\">
                <label class=\"control-label\" for=\"input-password\">";
        // line 55
        echo ($context["entry_password"] ?? null);
        echo "</label>
                <input type=\"password\" name=\"password\" value=\"";
        // line 56
        echo ($context["password"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_password"] ?? null);
        echo "\" id=\"input-password\" class=\"form-control\" />
                <a href=\"";
        // line 57
        echo ($context["forgotten"] ?? null);
        echo "\">";
        echo ($context["text_forgotten"] ?? null);
        echo "</a></div>
              <input type=\"submit\" value=\"";
        // line 58
        echo ($context["button_login"] ?? null);
        echo "\" class=\"btn btn-primary\" />
              ";
        // line 59
        if (($context["redirect"] ?? null)) {
            // line 60
            echo "              <input type=\"hidden\" name=\"redirect\" value=\"";
            echo ($context["redirect"] ?? null);
            echo "\" />
              ";
        }
        // line 62
        echo "            </form>
          </div>
        </div>
         </div>
        <!-- /end class row -->
        </div>
    </div> 
    ";
        // line 69
        if (($context["content_bottom"] ?? null)) {
            // line 70
            echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"col-sm-12\">";
            // line 72
            echo ($context["content_bottom"] ?? null);
            echo "</div>
      </div>
    </div>
    ";
        }
        // line 76
        echo "<!-- /end id -->
</div>
";
        // line 78
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/account/login.twig";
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
        return array (  214 => 78,  210 => 76,  203 => 72,  199 => 70,  197 => 69,  188 => 62,  182 => 60,  180 => 59,  176 => 58,  170 => 57,  164 => 56,  160 => 55,  152 => 52,  148 => 51,  143 => 49,  139 => 48,  135 => 47,  126 => 43,  122 => 42,  118 => 41,  114 => 40,  109 => 37,  101 => 33,  98 => 32,  90 => 28,  88 => 27,  84 => 25,  77 => 21,  73 => 19,  71 => 18,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/account/login.twig", "");
    }
}
