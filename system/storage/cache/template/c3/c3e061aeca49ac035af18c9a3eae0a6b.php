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

/* electronic/template/extension/module/featured.twig */
class __TwigTemplate_08508e0d13c2f8d0e8572c89a2ae2507 extends Template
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
        echo "<div class=\"section\">
      <div class=\"container\">
        <!-- row -->
        <div class=\"row\">
          <!-- section title -->
          <div class=\"col-md-12\">
            <div class=\"section-title\">
              <h3 class=\"title\">";
        // line 8
        echo ($context["heading_title"] ?? null);
        echo "</h3>
              <div id=\"slick-nav-featured\" class=\"products-slick-nav\"></div>
            </div>
          </div>
          <!-- Products tab & slick -->
          <div class=\"col-md-12\">
            <div class=\"row\">
              <div class=\"products-tabs\">
                  <div class=\"products-slick\" data-nav=\"#slick-nav-featured\">
                    ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 18
            echo "                    <div class=\"product\">
                      <div class=\"product-img\">
                        <img src=\"";
            // line 20
            echo twig_get_attribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 20);
            echo "\" alt=\"";
            echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 20);
            echo "\" class=\"img-responsive center-block\" >
                        <div class=\"product-label\">
                          ";
            // line 22
            if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 22)) {
                // line 23
                echo "                          ";
                if (twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 23)) {
                    // line 24
                    echo "                          <span class=\"sale\">- ";
                    echo twig_get_attribute($this->env, $this->source, $context["product"], "percent", [], "any", false, false, false, 24);
                    echo "</span>
                          ";
                }
                // line 25
                echo "  
                          ";
            }
            // line 26
            echo "  
                        </div>
                      </div>
                      <div class=\"product-body\">
                       <p class=\"product-category\"><a href=\"";
            // line 30
            echo twig_get_attribute($this->env, $this->source, $context["product"], "category_href", [], "any", false, false, false, 30);
            echo "\">";
            echo twig_get_attribute($this->env, $this->source, $context["product"], "category_title", [], "any", false, false, false, 30);
            echo "</a></p>
                        <h3 class=\"product-name\"><a href=\"";
            // line 31
            echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 31);
            echo "\">";
            echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 31);
            echo "</a></h3>
                          ";
            // line 32
            if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 32)) {
                // line 33
                echo "                          ";
                if ( !twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 33)) {
                    // line 34
                    echo "                             <h4 class=\"product-price\"> ";
                    echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 34);
                    echo "</h4>
                          ";
                } else {
                    // line 36
                    echo "                            <h4 class=\"product-price\">";
                    echo twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 36);
                    echo " <del class=\"product-old-price\">";
                    echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 36);
                    echo "</del></h4> ";
                }
                echo " 
                         ";
            }
            // line 37
            echo " 

                         ";
            // line 39
            if (twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 39)) {
                // line 40
                echo "                          <div class=\"product-rating\">
                          ";
                // line 41
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(range(1, 5));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 42
                    echo "                            ";
                    if ((twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 42) < $context["i"])) {
                        echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                    } else {
                        echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                    }
                    // line 43
                    echo "                            ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 44
                echo "                          </div>
                          ";
            } else {
                // line 45
                echo " 
                            <div class=\"product-rating\"></div>
                          ";
            }
            // line 48
            echo "
                        <div class=\"product-btns\">
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
            // line 50
            echo ($context["button_wishlist"] ?? null);
            echo "\" onclick=\"wishlist.add('";
            echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 50);
            echo "');\"><i class=\"fa fa-heart\"></i></button>
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
            // line 51
            echo ($context["button_compare"] ?? null);
            echo "\" onclick=\"compare.add('";
            echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 51);
            echo "');\"><i class=\"fa fa-exchange\"></i></button>
                           <a class=\"quick-view\" data-toggle=\"tooltip\" href=\"";
            // line 52
            echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 52);
            echo "\" title=\"View\"><i class=\"fa fa-eye\"></i></a>
                           <button class=\"add-to-cart-btn btn-cart-icon\" onclick=\"cart.add('";
            // line 53
            echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 53);
            echo "');\"><i class=\"fa fa-shopping-basket\"></i></button>
                        </div>
                      </div>
                      <div class=\"add-to-cart\">
                        <button class=\"add-to-cart-btn\" onclick=\"cart.add('";
            // line 57
            echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 57);
            echo "');\">";
            echo ($context["button_cart"] ?? null);
            echo "</button>
                      </div>
                    </div>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 61
        echo "              
                  </div>
              </div>
            </div>
          </div>
          <!-- /row -->
        </div>
      </div>
</div>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/extension/module/featured.twig";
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
        return array (  201 => 61,  189 => 57,  182 => 53,  178 => 52,  172 => 51,  166 => 50,  162 => 48,  157 => 45,  153 => 44,  147 => 43,  140 => 42,  136 => 41,  133 => 40,  131 => 39,  127 => 37,  117 => 36,  111 => 34,  108 => 33,  106 => 32,  100 => 31,  94 => 30,  88 => 26,  84 => 25,  78 => 24,  75 => 23,  73 => 22,  66 => 20,  62 => 18,  58 => 17,  46 => 8,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/extension/module/featured.twig", "");
    }
}
