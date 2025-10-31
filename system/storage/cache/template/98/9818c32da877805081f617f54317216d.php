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

/* electronic/template/affiliate/login.twig */
class __TwigTemplate_21b84f2c25d5aafe842bf4e167b346f1 extends Template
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
<div id=\"affiliate-login\">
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
        echo "        <div id=\"content\">
             <h3>";
        // line 38
        echo ($context["heading_title"] ?? null);
        echo "</h3>
           ";
        // line 39
        echo ($context["text_description"] ?? null);
        echo "
            <div class=\"row\">
              <div class=\"col-sm-6\">
                <div class=\"well\">
                  <h4>";
        // line 43
        echo ($context["text_new_affiliate"] ?? null);
        echo "</h4>
                  <p>";
        // line 44
        echo ($context["text_register_account"] ?? null);
        echo "</p>
                  <a class=\"btn btn-primary\" href=\"";
        // line 45
        echo ($context["register"] ?? null);
        echo "\">";
        echo ($context["button_continue"] ?? null);
        echo "</a></div>
              </div>
                <div class=\"col-sm-6\">
                  <div class=\"well\">
                    <h4>";
        // line 49
        echo ($context["text_returning_affiliate"] ?? null);
        echo "</h4>
                    <p><strong>";
        // line 50
        echo ($context["text_i_am_returning_affiliate"] ?? null);
        echo "</strong></p>
                    <form action=\"";
        // line 51
        echo ($context["action"] ?? null);
        echo "\" method=\"post\" enctype=\"multipart/form-data\">
                      <div class=\"form-group\">
                        <label class=\"control-label\" for=\"input-email\">";
        // line 53
        echo ($context["entry_email"] ?? null);
        echo "</label>
                        <input type=\"text\" name=\"email\" value=\"";
        // line 54
        echo ($context["email"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_email"] ?? null);
        echo "\" id=\"input-email\" class=\"form-control\" />
                      </div>
                      <div class=\"form-group\">
                        <label class=\"control-label\" for=\"input-password\">";
        // line 57
        echo ($context["entry_password"] ?? null);
        echo "</label>
                        <input type=\"password\" name=\"password\" value=\"";
        // line 58
        echo ($context["password"] ?? null);
        echo "\" placeholder=\"";
        echo ($context["entry_password"] ?? null);
        echo "\" id=\"input-password\" class=\"form-control\" />
                        <a href=\"";
        // line 59
        echo ($context["forgotten"] ?? null);
        echo "\">";
        echo ($context["text_forgotten"] ?? null);
        echo "</a> </div>
                      <input type=\"submit\" value=\"";
        // line 60
        echo ($context["button_login"] ?? null);
        echo "\" class=\"btn btn-primary\" />
                      ";
        // line 61
        if (($context["redirect"] ?? null)) {
            // line 62
            echo "                      <input type=\"hidden\" name=\"redirect\" value=\"";
            echo ($context["redirect"] ?? null);
            echo "\" />
                      ";
        }
        // line 64
        echo "                    </form>
                  </div>
                </div>
              </div>

         </div> <!-- /end id content -->
        </div> <!-- /end class container -->
    </div><!-- /end section --> 
   ";
        // line 72
        if (($context["content_bottom"] ?? null)) {
            // line 73
            echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"col-sm-12\">";
            // line 75
            echo ($context["content_bottom"] ?? null);
            echo "</div>
      </div>
    </div>
    ";
        }
        // line 79
        echo "<!-- /end id -->
</div>
";
        // line 81
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/affiliate/login.twig";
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
        return array (  220 => 81,  216 => 79,  209 => 75,  205 => 73,  203 => 72,  193 => 64,  187 => 62,  185 => 61,  181 => 60,  175 => 59,  169 => 58,  165 => 57,  157 => 54,  153 => 53,  148 => 51,  144 => 50,  140 => 49,  131 => 45,  127 => 44,  123 => 43,  116 => 39,  112 => 38,  109 => 37,  101 => 33,  98 => 32,  90 => 28,  88 => 27,  84 => 25,  77 => 21,  73 => 19,  71 => 18,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/affiliate/login.twig", "");
    }
}
