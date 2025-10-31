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

/* electronic/template/common/footer.twig */
class __TwigTemplate_f977f91c912fc108477c304cfbcb1ca6 extends Template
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
        echo "<!-- FOOTER -->
    <footer id=\"footer\">
      <!-- top footer -->
      <div class=\"section\">
        <!-- container -->
        <div class=\"container\">
          <!-- row -->
          <div class=\"row\">
            <div class=\"col-md-4 col-xs-6\">
              <div class=\"footer\">
                ";
        // line 11
        if (($context["logo"] ?? null)) {
            echo "<a href=\"";
            echo ($context["home"] ?? null);
            echo "\"><img src=\"";
            echo ($context["logo"] ?? null);
            echo "\" title=\"";
            echo ($context["name"] ?? null);
            echo "\" alt=\"";
            echo ($context["name"] ?? null);
            echo "\" class=\"img-responsive\" /></a>
                ";
        } else {
            // line 13
            echo "                 <h1><a href=\"";
            echo ($context["home"] ?? null);
            echo "\">";
            echo ($context["name"] ?? null);
            echo "</a></h1>
                ";
        }
        // line 14
        echo " 
                <ul class=\"footer-links\">
                  <li><a href=\"#\"><i class=\"fa fa-map-marker\"></i>";
        // line 16
        echo ($context["address"] ?? null);
        echo "</a></li>
                  <li><a href=\"#\"><i class=\"fa fa-phone\"></i>";
        // line 17
        echo ($context["telephone"] ?? null);
        echo "</a></li>
                  <li><a href=\"#\"><i class=\"fa fa-envelope-o\"></i>";
        // line 18
        echo ($context["email"] ?? null);
        echo "</a></li>
                </ul>
                 <ul class=\"footer-social\">
                  <li><a href=\"#\"><i class=\"fa fa-facebook\"></i></a></li>
                  <li><a href=\"#\"><i class=\"fa fa-twitter\"></i></a></li>
                  <li><a href=\"#\"><i class=\"fa fa-google-plus\"></i></a></li>
                  <li><a href=\"#\"><i class=\"fa fa-linkedin\"></i></a></li>
                  <li><a href=\"#\"><i class=\"fa fa-pinterest-p\"></i></a></li>
                  <li><a href=\"#\"><i class=\"fa fa-vimeo\"></i></a></li>
                </ul>
              </div>
            </div>
           
             ";
        // line 31
        if (($context["informations"] ?? null)) {
            // line 32
            echo "            <div class=\"col-md-3 col-xs-6\">
              <div class=\"footer\">
                <h3 class=\"footer-title\">";
            // line 34
            echo ($context["text_information"] ?? null);
            echo "</h3>
                <ul class=\"footer-links\">
                 ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["informations"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["information"]) {
                // line 37
                echo "                  <li><a href=\"";
                echo twig_get_attribute($this->env, $this->source, $context["information"], "href", [], "any", false, false, false, 37);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["information"], "title", [], "any", false, false, false, 37);
                echo "</a></li>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['information'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 39
            echo "                  <li><a href=\"";
            echo ($context["contact"] ?? null);
            echo "\">";
            echo ($context["text_contact"] ?? null);
            echo "</a></li>
                </ul>

              </div>
            </div>
             ";
        }
        // line 45
        echo "              <div class=\"clearfix visible-xs\"></div>
            <div class=\"col-md-3 col-xs-6\">
              <div class=\"footer\">
                <h3 class=\"footer-title\"> ";
        // line 48
        echo ($context["text_extra"] ?? null);
        echo "</h3>
                <ul class=\"footer-links\">
                  <li><a href=\"";
        // line 50
        echo ($context["manufacturer"] ?? null);
        echo "\">";
        echo ($context["text_manufacturer"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 51
        echo ($context["return"] ?? null);
        echo "\">";
        echo ($context["text_return"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 52
        echo ($context["voucher"] ?? null);
        echo "\">";
        echo ($context["text_voucher"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 53
        echo ($context["affiliate"] ?? null);
        echo "\">";
        echo ($context["text_affiliate"] ?? null);
        echo "</a></li>
                 <li><a href=\"";
        // line 54
        echo ($context["special"] ?? null);
        echo "\">";
        echo ($context["text_special"] ?? null);
        echo "</a></li>
                </ul>
              </div>
            </div>
           <div class=\"col-md-2 col-xs-6\">
              <div class=\"footer\">
                 <h3 class=\"footer-title\"> ";
        // line 60
        echo ($context["text_account"] ?? null);
        echo " </h3>
                <ul class=\"footer-links\">
                  <li><a href=\"";
        // line 62
        echo ($context["account"] ?? null);
        echo "\">";
        echo ($context["text_account"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 63
        echo ($context["order"] ?? null);
        echo "\">";
        echo ($context["text_order"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 64
        echo ($context["wishlist"] ?? null);
        echo "\">";
        echo ($context["text_wishlist"] ?? null);
        echo "</a></li>
                  <li><a href=\"";
        // line 65
        echo ($context["newsletter"] ?? null);
        echo "\">";
        echo ($context["text_newsletter"] ?? null);
        echo "</a></li>
                </ul>
              </div>
            </div>
          </div>
          <!-- /row -->
        </div>
        <!-- /container -->
      </div>
      <!-- /top footer -->

      <!-- bottom footer -->
      <div id=\"bottom-footer\" class=\"section\">
        <div class=\"container\">
          <!-- row -->
          <div class=\"row\">
            <div class=\"col-md-12 text-center\">
              <span class=\"copyright\">
               ";
        // line 83
        echo ($context["powered"] ?? null);
        echo " ||
               Develop By <a href=\"https://www.blogitcode.com/\">BlogITCode</a> - made with <i class=\"fa fa-heart-o\" aria-hidden=\"true\"></i> by <a href=\"https://colorlib.com\" target=\"_blank\">Colorlib</a>
              </span>
            </div>
          </div>
            <!-- /row -->
        </div>
        <!-- /container -->
      </div>
      <!-- /bottom footer -->
    </footer>
    <!-- /FOOTER -->
";
        // line 95
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["styles"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["style"]) {
            // line 96
            echo "<link href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["style"], "href", [], "any", false, false, false, 96);
            echo "\" type=\"text/css\" rel=\"";
            echo twig_get_attribute($this->env, $this->source, $context["style"], "rel", [], "any", false, false, false, 96);
            echo "\" media=\"";
            echo twig_get_attribute($this->env, $this->source, $context["style"], "media", [], "any", false, false, false, 96);
            echo "\" />
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['style'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 98
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["scripts"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["script"]) {
            // line 99
            echo "<script src=\"";
            echo $context["script"];
            echo "\" type=\"text/javascript\"></script>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['script'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 101
        echo "<!--
 Theme is free use and you are free to remove backlink blogitcode.com but link back to Colorlib can't be removed. Template is licensed under CC BY 3.0.. if you want, but its generally accepted practise to make a small donation
 via PayPal to https://www.paypal.com/paypalme/huudinh
//-->
</body></html>";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/common/footer.twig";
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
        return array (  272 => 101,  263 => 99,  259 => 98,  246 => 96,  242 => 95,  227 => 83,  204 => 65,  198 => 64,  192 => 63,  186 => 62,  181 => 60,  170 => 54,  164 => 53,  158 => 52,  152 => 51,  146 => 50,  141 => 48,  136 => 45,  124 => 39,  113 => 37,  109 => 36,  104 => 34,  100 => 32,  98 => 31,  82 => 18,  78 => 17,  74 => 16,  70 => 14,  62 => 13,  49 => 11,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/common/footer.twig", "");
    }
}
