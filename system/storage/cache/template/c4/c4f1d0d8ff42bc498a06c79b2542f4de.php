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

/* electronic/template/product/category.twig */
class __TwigTemplate_77642699d938f0fe96d75a8f6e79cdca extends Template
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
<div id=\"product-category\">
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
          ";
            // line 21
            echo ($context["content_top"] ?? null);
            echo "
      </div>
    </div>
     ";
        }
        // line 25
        echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"row\">
        ";
        // line 28
        echo ($context["column_left"] ?? null);
        echo "
        ";
        // line 29
        if ((($context["column_left"] ?? null) && ($context["column_right"] ?? null))) {
            // line 30
            echo "        ";
            $context["class"] = "col-sm-6";
            // line 31
            echo "        ";
        } elseif ((($context["column_left"] ?? null) || ($context["column_right"] ?? null))) {
            // line 32
            echo "        ";
            $context["class"] = "col-sm-9";
            // line 33
            echo "        ";
        } else {
            // line 34
            echo "        ";
            $context["class"] = "col-sm-12";
            // line 35
            echo "        ";
        }
        // line 36
        echo "        <div id=\"content\" class=\"";
        echo ($context["class"] ?? null);
        echo "\">
        ";
        // line 37
        if (($context["products"] ?? null)) {
            // line 38
            echo "            <!-- store top filter -->
            <div class=\"store-filter clearfix\">
             
              <div class=\"store-sort\">
                <label>
                 ";
            // line 43
            echo ($context["text_sort"] ?? null);
            echo "
                  <select id=\"input-sort\" class=\"input-select\" onchange=\"location = this.value;\">
                    ";
            // line 45
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable($context["sorts"]);
            foreach ($context['_seq'] as $context["_key"] => $context["sorts"]) {
                // line 46
                echo "                    ";
                if ((twig_get_attribute($this->env, $this->source, $context["sorts"], "value", [], "any", false, false, false, 46) == twig_sprintf("%s-%s", ($context["sort"] ?? null), ($context["order"] ?? null)))) {
                    // line 47
                    echo "                    <option value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["sorts"], "href", [], "any", false, false, false, 47);
                    echo "\" selected=\"selected\">";
                    echo twig_get_attribute($this->env, $this->source, $context["sorts"], "text", [], "any", false, false, false, 47);
                    echo "</option>
                    ";
                } else {
                    // line 49
                    echo "                    <option value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["sorts"], "href", [], "any", false, false, false, 49);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["sorts"], "text", [], "any", false, false, false, 49);
                    echo "</option>
                    ";
                }
                // line 51
                echo "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['sorts'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 52
            echo "                  </select>
                </label>

                <label>
                   ";
            // line 56
            echo ($context["text_limit"] ?? null);
            echo "
                   <select id=\"input-limit\" class=\"input-select\" onchange=\"location = this.value;\">
                    ";
            // line 58
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable($context["limits"]);
            foreach ($context['_seq'] as $context["_key"] => $context["limits"]) {
                // line 59
                echo "                    ";
                if ((twig_get_attribute($this->env, $this->source, $context["limits"], "value", [], "any", false, false, false, 59) == ($context["limit"] ?? null))) {
                    // line 60
                    echo "                    <option value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["limits"], "href", [], "any", false, false, false, 60);
                    echo "\" selected=\"selected\">";
                    echo twig_get_attribute($this->env, $this->source, $context["limits"], "text", [], "any", false, false, false, 60);
                    echo "</option>
                    ";
                } else {
                    // line 62
                    echo "                    <option value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["limits"], "href", [], "any", false, false, false, 62);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["limits"], "text", [], "any", false, false, false, 62);
                    echo "</option>
                    ";
                }
                // line 64
                echo "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['limits'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 65
            echo "                  </select>
                </label>
              </div>
               <div class=\"store-sort\">
                <label>
                   <div class=\"form-group form-prd-cate\"><a href=\"";
            // line 70
            echo ($context["compare"] ?? null);
            echo "\" id=\"compare-total\" class=\"btn btn-compare\">";
            echo ($context["text_compare"] ?? null);
            echo "</a></div>
                </label>
               </div>
              <ul class=\"store-grid hidden-xs\">
                <button type=\"button\" id=\"grid-view\" class=\"btn btn-view\" data-toggle=\"tooltip\" title=\"";
            // line 74
            echo ($context["button_grid"] ?? null);
            echo "\"><i class=\"fa fa-th\"></i></button>
                 <button type=\"button\" id=\"list-view\" class=\"btn btn-view\" data-toggle=\"tooltip\" title=\"";
            // line 75
            echo ($context["button_list"] ?? null);
            echo "\"><i class=\"fa fa-th-list\"></i></button>
                
              </ul>
            </div>
            <!-- /store top filter -->
            <!-- store products -->
            <div class=\"row\">
              ";
            // line 82
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                echo "   
              <div class=\"product-layout product-list col-xs-12\">
                 <div class=\"product\">
                      <div class=\"product-img\">
                        <img src=\"";
                // line 86
                echo twig_get_attribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 86);
                echo "\" alt=\"";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 86);
                echo "\" class=\"img-responsive center-block\" >
                        <div class=\"product-label\">
                          ";
                // line 88
                if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 88)) {
                    // line 89
                    echo "                          ";
                    if (twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 89)) {
                        // line 90
                        echo "                          <span class=\"sale\">- ";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "percent", [], "any", false, false, false, 90);
                        echo "</span>
                          ";
                    }
                    // line 91
                    echo "  
                          ";
                }
                // line 92
                echo "  
                        </div>
                      </div>
                      <div class=\"product-body\">
                        <h3 class=\"product-name\"><a href=\"";
                // line 96
                echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 96);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 96);
                echo "</a></h3>
                        <div class=\"product-desc\">";
                // line 97
                echo twig_get_attribute($this->env, $this->source, $context["product"], "description", [], "any", false, false, false, 97);
                echo "</div>
                          ";
                // line 98
                if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 98)) {
                    // line 99
                    echo "                          ";
                    if ( !twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 99)) {
                        // line 100
                        echo "                             <h4 class=\"product-price\"> ";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 100);
                        echo "</h4>
                          ";
                    } else {
                        // line 102
                        echo "                            <h4 class=\"product-price\">";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 102);
                        echo " <del class=\"product-old-price\">";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 102);
                        echo "</del></h4> ";
                    }
                    echo " 
                         ";
                }
                // line 103
                echo " 

                         ";
                // line 105
                if (twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 105)) {
                    // line 106
                    echo "                          <div class=\"product-rating\">
                          ";
                    // line 107
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(range(1, 5));
                    foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                        // line 108
                        echo "                            ";
                        if ((twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 108) < $context["i"])) {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        } else {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        }
                        // line 109
                        echo "                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 110
                    echo "                          </div>
                          ";
                } else {
                    // line 111
                    echo " 
                            <div class=\"product-rating\"></div>
                          ";
                }
                // line 114
                echo "
                        <div class=\"product-btns\">
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
                // line 116
                echo ($context["button_wishlist"] ?? null);
                echo "\" onclick=\"wishlist.add('";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 116);
                echo "');\"><i class=\"fa fa-heart\"></i></button>
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
                // line 117
                echo ($context["button_compare"] ?? null);
                echo "\" onclick=\"compare.add('";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 117);
                echo "');\"><i class=\"fa fa-exchange\"></i></button>
                           <a class=\"quick-view\" data-toggle=\"tooltip\" href=\"";
                // line 118
                echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 118);
                echo "\" title=\"View\"><i class=\"fa fa-eye\"></i></a>
                          <button class=\"add-to-cart-btn btn-cart-icon\" onclick=\"cart.add('";
                // line 119
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 119);
                echo "');\"><i class=\"fa fa-shopping-basket\"></i></button>
                        </div>
                      </div>
                      <div class=\"add-to-cart\">
                        <button class=\"add-to-cart-btn\" onclick=\"cart.add('";
                // line 123
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 123);
                echo "');\">";
                echo ($context["button_cart"] ?? null);
                echo "</button>
                      </div>
                    </div>
                </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 127
            echo " 
            </div>
             <div class=\"row\">
              <div class=\"section-pagination\">
              <div class=\"col-sm-6 text-left\">";
            // line 131
            echo ($context["pagination"] ?? null);
            echo "</div>
              <div class=\"col-sm-6 text-right\">";
            // line 132
            echo ($context["results"] ?? null);
            echo "</div>
              </div>
            </div>
        ";
        }
        // line 136
        echo "        ";
        if (( !($context["categories"] ?? null) &&  !($context["products"] ?? null))) {
            // line 137
            echo "          <p>";
            echo ($context["text_empty"] ?? null);
            echo "</p>
          <div class=\"buttons\">
            <div class=\"pull-right\"><a href=\"";
            // line 139
            echo ($context["continue"] ?? null);
            echo "\" class=\"primary-btn\">";
            echo ($context["button_continue"] ?? null);
            echo "</a></div>
          </div>
          ";
        }
        // line 142
        echo "        </div>
        </div>
        ";
        // line 144
        echo ($context["column_right"] ?? null);
        echo "
      </div>
    </div>
    ";
        // line 147
        if (($context["content_bottom"] ?? null)) {
            // line 148
            echo "    <div class=\"section\">
      <div class=\"container\">
          ";
            // line 150
            echo ($context["content_bottom"] ?? null);
            echo "
      </div>
    </div>
     ";
        }
        // line 154
        echo "

</div>
";
        // line 157
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/product/category.twig";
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
        return array (  436 => 157,  431 => 154,  424 => 150,  420 => 148,  418 => 147,  412 => 144,  408 => 142,  400 => 139,  394 => 137,  391 => 136,  384 => 132,  380 => 131,  374 => 127,  361 => 123,  354 => 119,  350 => 118,  344 => 117,  338 => 116,  334 => 114,  329 => 111,  325 => 110,  319 => 109,  312 => 108,  308 => 107,  305 => 106,  303 => 105,  299 => 103,  289 => 102,  283 => 100,  280 => 99,  278 => 98,  274 => 97,  268 => 96,  262 => 92,  258 => 91,  252 => 90,  249 => 89,  247 => 88,  240 => 86,  231 => 82,  221 => 75,  217 => 74,  208 => 70,  201 => 65,  195 => 64,  187 => 62,  179 => 60,  176 => 59,  172 => 58,  167 => 56,  161 => 52,  155 => 51,  147 => 49,  139 => 47,  136 => 46,  132 => 45,  127 => 43,  120 => 38,  118 => 37,  113 => 36,  110 => 35,  107 => 34,  104 => 33,  101 => 32,  98 => 31,  95 => 30,  93 => 29,  89 => 28,  84 => 25,  77 => 21,  73 => 19,  71 => 18,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/product/category.twig", "");
    }
}
