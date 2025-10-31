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

/* electronic/template/product/product.twig */
class __TwigTemplate_b3d774f5251578a6d40ec142313694e1 extends Template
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
<div id=\"product-product\">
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
    <div class=\"section\">
    <div class=\"container\">
    <div class=\"row\">
    <!-- Begin item -->
      <div id=\"content\"></div>
      <!-- Product main img -->
        ";
        // line 24
        if ((($context["thumb"] ?? null) || ($context["images"] ?? null))) {
            // line 25
            echo "        <div class=\"col-md-5 col-md-push-2\">
            <div id=\"product-main-img\">
              ";
            // line 27
            if (($context["thumb"] ?? null)) {
                // line 28
                echo "              <div class=\"product-preview\"><img src=\"";
                echo ($context["popup"] ?? null);
                echo "\" alt=\"";
                echo ($context["heading_title"] ?? null);
                echo "\" title=\"";
                echo ($context["heading_title"] ?? null);
                echo "\"></div>
              ";
            }
            // line 30
            echo "             ";
            if (($context["images"] ?? null)) {
                // line 31
                echo "                ";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["images"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                    // line 32
                    echo "                <div class=\"product-preview\">
                   <img src=\"";
                    // line 33
                    echo twig_get_attribute($this->env, $this->source, $context["image"], "popup", [], "any", false, false, false, 33);
                    echo "\" alt=\"";
                    echo ($context["heading_title"] ?? null);
                    echo "\" title=\"";
                    echo ($context["heading_title"] ?? null);
                    echo "\" >
                </div>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['image'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 36
                echo "              ";
            }
            echo " 
            </div>
          </div>
          <div class=\"col-md-2  col-md-pull-5\">
            <div id=\"product-imgs\">
               ";
            // line 41
            if (($context["thumb"] ?? null)) {
                // line 42
                echo "              <div class=\"product-preview\"> <img src=\"";
                echo ($context["thumb"] ?? null);
                echo "\" alt=\"";
                echo ($context["heading_title"] ?? null);
                echo "\" title=\"";
                echo ($context["heading_title"] ?? null);
                echo "\" class=\"center-block\"></div>
              ";
            }
            // line 44
            echo "              ";
            if (($context["images"] ?? null)) {
                // line 45
                echo "                ";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["images"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["image"]) {
                    // line 46
                    echo "              <div class=\"product-preview\">
                 <img src=\"";
                    // line 47
                    echo twig_get_attribute($this->env, $this->source, $context["image"], "thumb", [], "any", false, false, false, 47);
                    echo "\" alt=\"";
                    echo ($context["heading_title"] ?? null);
                    echo "\" title=\"";
                    echo ($context["heading_title"] ?? null);
                    echo "\" class=\"center-block\">
              </div>
              ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['image'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 50
                echo "              ";
            }
            // line 51
            echo "            </div>
          </div>
        ";
        }
        // line 53
        echo "    
         <!-- Product details -->
          <div class=\"col-md-5\">
            <div class=\"product-details\">
              <h2 class=\"product-name\">";
        // line 57
        echo ($context["heading_title"] ?? null);
        echo "</h2>
               <div>
              ";
        // line 59
        if (($context["review_status"] ?? null)) {
            // line 60
            echo "                <div class=\"product-rating\">
                  ";
            // line 61
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(range(1, 5));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 62
                echo "                  ";
                if ((($context["rating"] ?? null) < $context["i"])) {
                    echo " 
                    <span class=\"fa fa-stack\"> <i class=\"fa fa-star-o fa-stack-1x\"></i></span>
                    ";
                } else {
                    // line 65
                    echo "                    <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-1x\"></i><i class=\"fa fa-star-o fa-stack-1x\"></i></span>
                    ";
                }
                // line 67
                echo "                  ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            echo " 
                  </div>
                    <a class=\"review-link\">";
            // line 69
            echo ($context["reviews"] ?? null);
            echo " || ";
            echo ($context["total_sales"] ?? null);
            echo " sales</a>
                  
              ";
        }
        // line 72
        echo "              </div>
              <div>
                ";
        // line 74
        if (($context["price"] ?? null)) {
            // line 75
            echo "                  ";
            if ( !($context["special"] ?? null)) {
                // line 76
                echo "                  <h3 class=\"product-price\">";
                echo ($context["price"] ?? null);
                echo "</h3>
                  ";
            } else {
                // line 78
                echo "                   <h3 class=\"product-price\">";
                echo ($context["special"] ?? null);
                echo " <del class=\"product-old-price\">";
                echo ($context["price"] ?? null);
                echo "</del></h3>
                  ";
            }
            // line 80
            echo "                ";
        }
        echo " 
                ";
        // line 81
        if (($context["price"] ?? null)) {
            // line 82
            echo "                  <ul class=\"list-unstyled\">
                  ";
            // line 83
            if (($context["tax"] ?? null)) {
                // line 84
                echo "                   <li>";
                echo ($context["text_tax"] ?? null);
                echo " ";
                echo ($context["tax"] ?? null);
                echo "</li>
                  ";
            }
            // line 86
            echo "                  ";
            if (($context["points"] ?? null)) {
                // line 87
                echo "                   <li>";
                echo ($context["text_points"] ?? null);
                echo " ";
                echo ($context["points"] ?? null);
                echo "</li>
                  ";
            }
            // line 89
            echo "                  ";
            if (($context["discounts"] ?? null)) {
                // line 90
                echo "                  ";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(($context["discounts"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["discount"]) {
                    // line 91
                    echo "                  <li>";
                    echo twig_get_attribute($this->env, $this->source, $context["discount"], "quantity", [], "any", false, false, false, 91);
                    echo ($context["text_discount"] ?? null);
                    echo twig_get_attribute($this->env, $this->source, $context["discount"], "price", [], "any", false, false, false, 91);
                    echo "</li>
                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['discount'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 93
                echo "                  ";
            }
            // line 94
            echo "                  </ul>
                ";
        }
        // line 95
        echo " 
              </div>
               <hr>
               <ul class=\"list-unstyled\">
                ";
        // line 99
        if (($context["manufacturer"] ?? null)) {
            // line 100
            echo "                <li>";
            echo ($context["text_manufacturer"] ?? null);
            echo " <a href=\"";
            echo ($context["manufacturers"] ?? null);
            echo "\">";
            echo ($context["manufacturer"] ?? null);
            echo "</a></li>
                ";
        }
        // line 102
        echo "                <li>";
        echo ($context["text_model"] ?? null);
        echo " ";
        echo ($context["model"] ?? null);
        echo "</li>
                ";
        // line 103
        if (($context["reward"] ?? null)) {
            // line 104
            echo "                <li>";
            echo ($context["text_reward"] ?? null);
            echo " ";
            echo ($context["reward"] ?? null);
            echo "</li>
                ";
        }
        // line 106
        echo "              </ul>
              <div>
              </div>
             <div id=\"product\">
              <div class=\"product-options\">
               ";
        // line 111
        if (($context["options"] ?? null)) {
            // line 112
            echo "                ";
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["options"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["option"]) {
                // line 113
                echo "
                  ";
                // line 114
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 114) == "radio")) {
                    // line 115
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 115)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\">";
                    // line 116
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 116);
                    echo "</label>
                    <div id=\"input-option";
                    // line 117
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 117);
                    echo "\"> 
                    ";
                    // line 118
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, $context["option"], "product_option_value", [], "any", false, false, false, 118));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 119
                        echo "                      <div class=\"radio\">
                        <label>
                          <input type=\"radio\" name=\"option[";
                        // line 121
                        echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 121);
                        echo "]\" value=\"";
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "product_option_value_id", [], "any", false, false, false, 121);
                        echo "\" />
                          ";
                        // line 122
                        if (twig_get_attribute($this->env, $this->source, $context["option_value"], "image", [], "any", false, false, false, 122)) {
                            echo " <img src=\"";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "image", [], "any", false, false, false, 122);
                            echo "\" alt=\"";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "name", [], "any", false, false, false, 122);
                            echo " ";
                            if (twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 122)) {
                                echo " ";
                                echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price_prefix", [], "any", false, false, false, 122);
                                echo " ";
                                echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 122);
                                echo " ";
                            }
                            echo "\" class=\"img-thumbnail\" /> ";
                        }
                        echo "                  
                          ";
                        // line 123
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "name", [], "any", false, false, false, 123);
                        echo "
                          ";
                        // line 124
                        if (twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 124)) {
                            // line 125
                            echo "                          (";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price_prefix", [], "any", false, false, false, 125);
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 125);
                            echo ")
                          ";
                        }
                        // line 126
                        echo " </label>
                      </div>
                      ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 128
                    echo " 
                      </div>
                  </div>

                  ";
                }
                // line 133
                echo "
                   ";
                // line 134
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 134) == "select")) {
                    // line 135
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 135)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 136
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 136);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 136);
                    echo "</label>
                    <select name=\"option[";
                    // line 137
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 137);
                    echo "]\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 137);
                    echo "\" class=\"form-control\">
                      <option value=\"\">";
                    // line 138
                    echo ($context["text_select"] ?? null);
                    echo "</option>
                      ";
                    // line 139
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, $context["option"], "product_option_value", [], "any", false, false, false, 139));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 140
                        echo "                      <option value=\"";
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "product_option_value_id", [], "any", false, false, false, 140);
                        echo "\">";
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "name", [], "any", false, false, false, 140);
                        echo "
                      ";
                        // line 141
                        if (twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 141)) {
                            // line 142
                            echo "                      (";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price_prefix", [], "any", false, false, false, 142);
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 142);
                            echo ")
                      ";
                        }
                        // line 143
                        echo " </option>
                      ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 145
                    echo "                    </select>
                  </div>
                  ";
                }
                // line 148
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 148) == "checkbox")) {
                    // line 149
                    echo "                      <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 149)) {
                        echo " required ";
                    }
                    echo "\">
                        <label class=\"control-label\">";
                    // line 150
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 150);
                    echo "</label>
                        <div id=\"input-option";
                    // line 151
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 151);
                    echo "\"> ";
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, $context["option"], "product_option_value", [], "any", false, false, false, 151));
                    foreach ($context['_seq'] as $context["_key"] => $context["option_value"]) {
                        // line 152
                        echo "                          <div class=\"checkbox\">
                            <label>
                              <input type=\"checkbox\" name=\"option[";
                        // line 154
                        echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 154);
                        echo "][]\" value=\"";
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "product_option_value_id", [], "any", false, false, false, 154);
                        echo "\" />
                              ";
                        // line 155
                        if (twig_get_attribute($this->env, $this->source, $context["option_value"], "image", [], "any", false, false, false, 155)) {
                            echo " <img src=\"";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "image", [], "any", false, false, false, 155);
                            echo "\" alt=\"";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "name", [], "any", false, false, false, 155);
                            echo " ";
                            if (twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 155)) {
                                echo " ";
                                echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price_prefix", [], "any", false, false, false, 155);
                                echo " ";
                                echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 155);
                                echo " ";
                            }
                            echo "\" class=\"img-thumbnail\" /> ";
                        }
                        // line 156
                        echo "                              ";
                        echo twig_get_attribute($this->env, $this->source, $context["option_value"], "name", [], "any", false, false, false, 156);
                        echo "
                              ";
                        // line 157
                        if (twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 157)) {
                            // line 158
                            echo "                              (";
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price_prefix", [], "any", false, false, false, 158);
                            echo twig_get_attribute($this->env, $this->source, $context["option_value"], "price", [], "any", false, false, false, 158);
                            echo ")
                              ";
                        }
                        // line 159
                        echo " </label>
                          </div>
                          ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option_value'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 161
                    echo " </div>
                      </div>
                  ";
                }
                // line 164
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 164) == "text")) {
                    // line 165
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 165)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 166
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 166);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 166);
                    echo "</label>
                    <input type=\"text\" name=\"option[";
                    // line 167
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 167);
                    echo "]\" value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 167);
                    echo "\" placeholder=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 167);
                    echo "\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 167);
                    echo "\" class=\"form-control\" />
                  </div>
                  ";
                }
                // line 170
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 170) == "textarea")) {
                    // line 171
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 171)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 172
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 172);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 172);
                    echo "</label>
                    <textarea name=\"option[";
                    // line 173
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 173);
                    echo "]\" rows=\"5\" placeholder=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 173);
                    echo "\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 173);
                    echo "\" class=\"form-control\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 173);
                    echo "</textarea>
                  </div>
                  ";
                }
                // line 176
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 176) == "file")) {
                    // line 177
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 177)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\">";
                    // line 178
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 178);
                    echo "</label>
                    <button type=\"button\" id=\"button-upload";
                    // line 179
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 179);
                    echo "\" data-loading-text=\"";
                    echo ($context["text_loading"] ?? null);
                    echo "\" class=\"btn btn-default btn-block\"><i class=\"fa fa-upload\"></i> ";
                    echo ($context["button_upload"] ?? null);
                    echo "</button>
                    <input type=\"hidden\" name=\"option[";
                    // line 180
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 180);
                    echo "]\" value=\"\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 180);
                    echo "\" />
                  </div>
                  ";
                }
                // line 183
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 183) == "date")) {
                    // line 184
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 184)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 185
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 185);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 185);
                    echo "</label>
                    <div class=\"input-group date\">
                      <input type=\"text\" name=\"option[";
                    // line 187
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 187);
                    echo "]\" value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 187);
                    echo "\" data-date-format=\"YYYY-MM-DD\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 187);
                    echo "\" class=\"form-control\" />
                      <span class=\"input-group-btn\">
                      <button class=\"btn btn-default\" type=\"button\"><i class=\"fa fa-calendar\"></i></button>
                      </span></div>
                  </div>
                  ";
                }
                // line 193
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 193) == "datetime")) {
                    // line 194
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 194)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 195
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 195);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 195);
                    echo "</label>
                    <div class=\"input-group datetime\">
                      <input type=\"text\" name=\"option[";
                    // line 197
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 197);
                    echo "]\" value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 197);
                    echo "\" data-date-format=\"YYYY-MM-DD HH:mm\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 197);
                    echo "\" class=\"form-control\" />
                      <span class=\"input-group-btn\">
                      <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                      </span></div>
                  </div>
                  ";
                }
                // line 203
                echo "                  ";
                if ((twig_get_attribute($this->env, $this->source, $context["option"], "type", [], "any", false, false, false, 203) == "time")) {
                    // line 204
                    echo "                  <div class=\"form-group";
                    if (twig_get_attribute($this->env, $this->source, $context["option"], "required", [], "any", false, false, false, 204)) {
                        echo " required ";
                    }
                    echo "\">
                    <label class=\"control-label\" for=\"input-option";
                    // line 205
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 205);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "name", [], "any", false, false, false, 205);
                    echo "</label>
                    <div class=\"input-group time\">
                      <input type=\"text\" name=\"option[";
                    // line 207
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 207);
                    echo "]\" value=\"";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "value", [], "any", false, false, false, 207);
                    echo "\" data-date-format=\"HH:mm\" id=\"input-option";
                    echo twig_get_attribute($this->env, $this->source, $context["option"], "product_option_id", [], "any", false, false, false, 207);
                    echo "\" class=\"form-control\" />
                      <span class=\"input-group-btn\">
                      <button type=\"button\" class=\"btn btn-default\"><i class=\"fa fa-calendar\"></i></button>
                      </span></div>
                  </div>
                  ";
                }
                // line 213
                echo "                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['option'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            echo "  
                ";
        }
        // line 215
        echo "                ";
        if (($context["recurrings"] ?? null)) {
            // line 216
            echo "                <hr>
                <div class=\"form-group required\">
                  <select name=\"recurring_id\" class=\"form-control\">
                    <option value=\"\">";
            // line 219
            echo ($context["text_select"] ?? null);
            echo "</option>
                    ";
            // line 220
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["recurrings"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["recurring"]) {
                // line 221
                echo "                    <option value=\"";
                echo twig_get_attribute($this->env, $this->source, $context["recurring"], "recurring_id", [], "any", false, false, false, 221);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["recurring"], "name", [], "any", false, false, false, 221);
                echo "</option>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['recurring'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 223
            echo "                  </select>
                  <div class=\"help-block\" id=\"recurring-description\"></div>
                </div>
               ";
        }
        // line 227
        echo "
              <div class=\"add-to-cart\">
                ";
        // line 229
        if ((($context["minimum"] ?? null) > 1)) {
            // line 230
            echo "                <div class=\"alert alert-info\"><i class=\"fa fa-info-circle\"></i> ";
            echo ($context["text_minimum"] ?? null);
            echo "</div>
                ";
        }
        // line 232
        echo "                <div class=\"qty-label\">
                  ";
        // line 233
        echo ($context["entry_qty"] ?? null);
        echo "
                  <div class=\"input-number\">
                    <input type=\"text\" name=\"quantity\" value=\"";
        // line 235
        echo ($context["minimum"] ?? null);
        echo "\" size=\"2\" id=\"input-quantity\" class=\"form-control\" >
                    <input type=\"hidden\" name=\"product_id\" value=\"";
        // line 236
        echo ($context["product_id"] ?? null);
        echo "\" />
                  </div>
                </div>
                <button id=\"button-cart\" class=\"add-to-cart-btn\" data-loading-text=\"";
        // line 239
        echo ($context["text_loading"] ?? null);
        echo "\"><i class=\"fa fa-shopping-cart\"></i>";
        echo ($context["button_cart"] ?? null);
        echo "</button>
              </div>
              </div>
            </div>

              <ul class=\"product-btns\">
                <button type=\"button\" data-toggle=\"tooltip\" class=\"btn btn-wishlist\" title=\"";
        // line 245
        echo ($context["button_wishlist"] ?? null);
        echo "\" onclick=\"wishlist.add('";
        echo ($context["product_id"] ?? null);
        echo "');\"><i class=\"fa-icon fa fa-heart\"></i>";
        echo ($context["button_wishlist"] ?? null);
        echo "</button>
                <button type=\"button\" data-toggle=\"tooltip\" class=\"btn btn-compare\" title=\"";
        // line 246
        echo ($context["button_compare"] ?? null);
        echo "\" onclick=\"compare.add('";
        echo ($context["product_id"] ?? null);
        echo "');\"><i class=\"fa-icon fa fa-exchange\"></i>";
        echo ($context["button_compare"] ?? null);
        echo "</button>
              </ul>
              ";
        // line 248
        if (($context["tags"] ?? null)) {
            // line 249
            echo "              <ul class=\"product-links\">  
              <li><i class=\"fa-icon fa fa-tags\" aria-hidden=\"true\"></i>";
            // line 250
            echo ($context["text_tags"] ?? null);
            echo "</li>
              ";
            // line 251
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(range(0, (twig_length_filter($this->env, ($context["tags"] ?? null)) - 1)));
            foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                // line 252
                echo "              ";
                if (($context["i"] < (twig_length_filter($this->env, ($context["tags"] ?? null)) - 1))) {
                    echo " 
               <li><a href=\"";
                    // line 253
                    echo twig_get_attribute($this->env, $this->source, (($__internal_compile_0 = ($context["tags"] ?? null)) && is_array($__internal_compile_0) || $__internal_compile_0 instanceof ArrayAccess ? ($__internal_compile_0[$context["i"]] ?? null) : null), "href", [], "any", false, false, false, 253);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, (($__internal_compile_1 = ($context["tags"] ?? null)) && is_array($__internal_compile_1) || $__internal_compile_1 instanceof ArrayAccess ? ($__internal_compile_1[$context["i"]] ?? null) : null), "tag", [], "any", false, false, false, 253);
                    echo "</a></li>,
              ";
                } else {
                    // line 254
                    echo " 
               <li> <a href=\"";
                    // line 255
                    echo twig_get_attribute($this->env, $this->source, (($__internal_compile_2 = ($context["tags"] ?? null)) && is_array($__internal_compile_2) || $__internal_compile_2 instanceof ArrayAccess ? ($__internal_compile_2[$context["i"]] ?? null) : null), "href", [], "any", false, false, false, 255);
                    echo "\">";
                    echo twig_get_attribute($this->env, $this->source, (($__internal_compile_3 = ($context["tags"] ?? null)) && is_array($__internal_compile_3) || $__internal_compile_3 instanceof ArrayAccess ? ($__internal_compile_3[$context["i"]] ?? null) : null), "tag", [], "any", false, false, false, 255);
                    echo "</a> </li>
              ";
                }
                // line 257
                echo "              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 258
            echo "              </ul>
              ";
        }
        // line 260
        echo "
              <ul class=\"product-links\">
                <li><i class=\"fa-icon fa fa-folder-open\" aria-hidden=\"true\"></i>Category:</li>
                 ";
        // line 263
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["linked_categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 264
            echo "                      <li><a href=\"";
            echo twig_get_attribute($this->env, $this->source, $context["category"], "href", [], "any", false, false, false, 264);
            echo "\">  ";
            echo twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 264);
            echo " </a></li>
                  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 266
        echo "
                </ul>
              <ul class=\"product-links\">
                <li>Share:</li>
                <li><a href=\"#\"><i class=\"fa fa-facebook\"></i></a></li>
                <li><a href=\"#\"><i class=\"fa fa-twitter\"></i></a></li>
                <li><a href=\"#\"><i class=\"fa fa-google-plus\"></i></a></li>
                <li><a href=\"#\"><i class=\"fa fa-envelope\"></i></a></li>
              </ul>
            </div>
          </div>
          <!-- /Product details -->
          <!-- Product tab -->
          <div class=\"col-md-12\">
            <div id=\"product-tab\">
              <ul class=\"tab-nav\">
                <li class=\"active\"><a data-toggle=\"tab\" href=\"#tab-description\">";
        // line 282
        echo ($context["tab_description"] ?? null);
        echo "</a></li>
                ";
        // line 283
        if (($context["attribute_groups"] ?? null)) {
            // line 284
            echo "                <li><a href=\"#tab-specification\" data-toggle=\"tab\">";
            echo ($context["tab_attribute"] ?? null);
            echo "</a></li>
                ";
        }
        // line 286
        echo "                ";
        if (($context["review_status"] ?? null)) {
            // line 287
            echo "                <li><a href=\"#tab-review\" data-toggle=\"tab\">";
            echo ($context["tab_review"] ?? null);
            echo "</a></li>
                ";
        }
        // line 289
        echo "              </ul>
              <div class=\"tab-content\">
                <div class=\"tab-pane active\" id=\"tab-description\">";
        // line 291
        echo ($context["description"] ?? null);
        echo "</div>
                ";
        // line 292
        if (($context["attribute_groups"] ?? null)) {
            // line 293
            echo "                <div class=\"tab-pane\" id=\"tab-specification\">
                  <table class=\"table table-bordered\">
                    ";
            // line 295
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["attribute_groups"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["attribute_group"]) {
                // line 296
                echo "                    <thead>
                      <tr>
                        <td colspan=\"2\"><strong>";
                // line 298
                echo twig_get_attribute($this->env, $this->source, $context["attribute_group"], "name", [], "any", false, false, false, 298);
                echo "</strong></td>
                      </tr>
                    </thead>
                    <tbody>
                    ";
                // line 302
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable(twig_get_attribute($this->env, $this->source, $context["attribute_group"], "attribute", [], "any", false, false, false, 302));
                foreach ($context['_seq'] as $context["_key"] => $context["attribute"]) {
                    // line 303
                    echo "                    <tr>
                      <td>";
                    // line 304
                    echo twig_get_attribute($this->env, $this->source, $context["attribute"], "name", [], "any", false, false, false, 304);
                    echo "</td>
                      <td>";
                    // line 305
                    echo twig_get_attribute($this->env, $this->source, $context["attribute"], "text", [], "any", false, false, false, 305);
                    echo "</td>
                    </tr>
                    ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['attribute'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 308
                echo "                      </tbody>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['attribute_group'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 310
            echo "                  </table>
                </div>
                ";
        }
        // line 313
        echo "                ";
        if (($context["review_status"] ?? null)) {
            // line 314
            echo "                <div class=\"tab-pane\" id=\"tab-review\">
                  <form class=\"form-horizontal\" id=\"form-review\">
                    <div id=\"review\"></div>
                    <h4><i class=\"fa-icon fa fa-pencil-square-o\" aria-hidden=\"true\"></i>";
            // line 317
            echo ($context["text_write"] ?? null);
            echo "</h4>
                    ";
            // line 318
            if (($context["review_guest"] ?? null)) {
                // line 319
                echo "                    <div class=\"form-group required\">
                      <div class=\"col-sm-12\">
                        <input type=\"text\" name=\"name\" value=\"";
                // line 321
                echo ($context["customer_name"] ?? null);
                echo "\" id=\"input-name\" class=\"form-control\" placeholder=\"";
                echo ($context["entry_name"] ?? null);
                echo "\" />
                      </div>
                    </div>
                    <div class=\"form-group required\">
                      <div class=\"col-sm-12\">
                        <textarea name=\"text\" rows=\"5\" id=\"input-review\" class=\"form-control\" placeholder=\"";
                // line 326
                echo ($context["entry_review"] ?? null);
                echo "\"></textarea>
                        <div class=\"help-block\">";
                // line 327
                echo ($context["text_note"] ?? null);
                echo "</div>
                      </div>
                    </div>
                    <div class=\"form-group required\">
                      <div class=\"col-sm-12\">
                        <label class=\"control-label\">";
                // line 332
                echo ($context["entry_rating"] ?? null);
                echo "</label>
                        &nbsp;&nbsp;&nbsp; ";
                // line 333
                echo ($context["entry_bad"] ?? null);
                echo "&nbsp;
                        <input type=\"radio\" name=\"rating\" value=\"1\" />
                        &nbsp;
                        <input type=\"radio\" name=\"rating\" value=\"2\" />
                        &nbsp;
                        <input type=\"radio\" name=\"rating\" value=\"3\" />
                        &nbsp;
                        <input type=\"radio\" name=\"rating\" value=\"4\" />
                        &nbsp;
                        <input type=\"radio\" name=\"rating\" value=\"5\" />
                        &nbsp;";
                // line 343
                echo ($context["entry_good"] ?? null);
                echo "</div>
                    </div>
                    ";
                // line 345
                echo ($context["captcha"] ?? null);
                echo "
                    <div class=\"buttons clearfix\">
                      <div class=\"pull-right\">
                        <button type=\"button\" id=\"button-review\" data-loading-text=\"";
                // line 348
                echo ($context["text_loading"] ?? null);
                echo "\" class=\"primary-btn\">";
                echo ($context["button_continue"] ?? null);
                echo "</button>
                      </div>
                    </div>
                    ";
            } else {
                // line 352
                echo "                    ";
                echo ($context["text_login"] ?? null);
                echo "
                    ";
            }
            // line 354
            echo "                  </form>
                </div>
            ";
        }
        // line 357
        echo "            </div>
            </div>
          </div>
          
    <!-- /Section -->

    <!-- End item -->
    </div>
    </div>
  </div>
  ";
        // line 367
        if (($context["products"] ?? null)) {
            // line 368
            echo "          <div class=\"section\">
          <!-- container -->
          <div class=\"container\">
            <!-- row -->
            <div class=\"row\">
              <div class=\"col-md-12\">
                <div class=\"section-title text-center\">
                  <h3 class=\"title\">";
            // line 375
            echo ($context["text_related"] ?? null);
            echo "</h3>
                </div>
              </div>
              ";
            // line 378
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
                // line 379
                echo "              <!-- product -->
              <div class=\"col-md-3 col-xs-6\">
                <div class=\"product\">
                  <div class=\"product-img\">
                      <img src=\"";
                // line 383
                echo twig_get_attribute($this->env, $this->source, $context["product"], "thumb", [], "any", false, false, false, 383);
                echo "\" alt=\"";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 383);
                echo "\" class=\"img-responsive center-block\" >
                    <div class=\"product-label\">
                      ";
                // line 385
                if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 385)) {
                    // line 386
                    echo "                          ";
                    if (twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 386)) {
                        // line 387
                        echo "                          <span class=\"sale\">- ";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "percent", [], "any", false, false, false, 387);
                        echo "</span>
                          ";
                    }
                    // line 388
                    echo "  
                      ";
                }
                // line 389
                echo "  
                    </div>
                  </div>
                  <div class=\"product-body\">
                    <p class=\"product-category\"><a href=\"";
                // line 393
                echo twig_get_attribute($this->env, $this->source, $context["product"], "category_href", [], "any", false, false, false, 393);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "category_title", [], "any", false, false, false, 393);
                echo "</a></p>
                    <h3 class=\"product-name\"><a href=\"";
                // line 394
                echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 394);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 394);
                echo "</a></h3>
                     ";
                // line 395
                if (twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 395)) {
                    // line 396
                    echo "                        ";
                    if ( !twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 396)) {
                        // line 397
                        echo "                         <h4 class=\"product-price\"> ";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 397);
                        echo "</h4>
                        ";
                    } else {
                        // line 399
                        echo "                        <h4 class=\"product-price\">";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "special", [], "any", false, false, false, 399);
                        echo " <del class=\"product-old-price\">";
                        echo twig_get_attribute($this->env, $this->source, $context["product"], "price", [], "any", false, false, false, 399);
                        echo "</del></h4> ";
                    }
                    echo " 
                      ";
                }
                // line 400
                echo " 
                     ";
                // line 401
                if (twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 401)) {
                    // line 402
                    echo "                          <div class=\"product-rating\">
                          ";
                    // line 403
                    $context['_parent'] = $context;
                    $context['_seq'] = twig_ensure_traversable(range(1, 5));
                    foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                        // line 404
                        echo "                            ";
                        if ((twig_get_attribute($this->env, $this->source, $context["product"], "rating", [], "any", false, false, false, 404) < $context["i"])) {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        } else {
                            echo " <span class=\"fa fa-stack\"><i class=\"fa fa-star fa-stack-2x\"></i><i class=\"fa fa-star-o fa-stack-2x\"></i></span> ";
                        }
                        // line 405
                        echo "                            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_iterated'], $context['_key'], $context['i'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 406
                    echo "                          </div>
                          ";
                } else {
                    // line 407
                    echo " 
                            <div class=\"product-rating\"></div>
                          ";
                }
                // line 410
                echo "                      
                    <div class=\"product-btns\">
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
                // line 412
                echo ($context["button_wishlist"] ?? null);
                echo "\" onclick=\"wishlist.add('";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 412);
                echo "');\"><i class=\"fa fa-heart\"></i></button>
                          <button type=\"button\" data-toggle=\"tooltip\" title=\"";
                // line 413
                echo ($context["button_compare"] ?? null);
                echo "\" onclick=\"compare.add('";
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 413);
                echo "');\"><i class=\"fa fa-exchange\"></i></button>
                           <a class=\"quick-view\" data-toggle=\"tooltip\" href=\"";
                // line 414
                echo twig_get_attribute($this->env, $this->source, $context["product"], "href", [], "any", false, false, false, 414);
                echo "\" title=\"View\"><i class=\"fa fa-eye\"></i></a>
                            <button class=\"add-to-cart-btn btn-cart-icon\" onclick=\"cart.add('";
                // line 415
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 415);
                echo "');\"><i class=\"fa fa-shopping-basket\"></i></button>
                        </div>
                  </div>
                   <div class=\"add-to-cart\">
                        <button class=\"add-to-cart-btn\" onclick=\"cart.add('";
                // line 419
                echo twig_get_attribute($this->env, $this->source, $context["product"], "product_id", [], "any", false, false, false, 419);
                echo "');\"> <span class=\"hidden-xs hidden-sm hidden-md\">";
                echo ($context["button_cart"] ?? null);
                echo "</span></button>
                      </div>
                </div>
              </div>
              <!-- /product -->
              <div class=\"clearfix visible-sm visible-xs\"></div>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 426
            echo "            </div>
            <!-- /row -->
          </div>
          <!-- /container -->
        </div>
         ";
        }
        // line 432
        echo "         ";
        if (($context["content_bottom"] ?? null)) {
            // line 433
            echo "         <div class=\"section\">
          <!-- container -->
          <div class=\"container\">
            <!-- row -->
            <div class=\"row\">
                <div class=\"col-md-12\">
                  ";
            // line 439
            echo ($context["content_bottom"] ?? null);
            echo "
                </div>
              </div>
           </div>
          </div>
         ";
        }
        // line 444
        echo " 
</div>

<script type=\"text/javascript\"><!--
\$('select[name=\\'recurring_id\\'], input[name=\"quantity\"]').change(function(){
  \$.ajax({
    url: 'index.php?route=product/product/getRecurringDescription',
    type: 'post',
    data: \$('input[name=\\'product_id\\'], input[name=\\'quantity\\'], select[name=\\'recurring_id\\']'),
    dataType: 'json',
    beforeSend: function() {
      \$('#recurring-description').html('');
    },
    success: function(json) {
      \$('.alert-dismissible, .text-danger').remove();

      if (json['success']) {
        \$('#recurring-description').html(json['success']);
      }
    }
  });
});
//--></script> 
<script type=\"text/javascript\"><!--
\$('#button-cart').on('click', function() {
  \$.ajax({
    url: 'index.php?route=checkout/cart/add',
    type: 'post',
    data: \$('#product input[type=\\'text\\'], #product input[type=\\'hidden\\'], #product input[type=\\'radio\\']:checked, #product input[type=\\'checkbox\\']:checked, #product select, #product textarea'),
    dataType: 'json',
    beforeSend: function() {
      \$('#button-cart').button('loading');
    },
    complete: function() {
      \$('#button-cart').button('reset');
    },
    success: function(json) {
      \$('.alert-dismissible, .text-danger').remove();
      \$('.form-group').removeClass('has-error');

      if (json['error']) {
        if (json['error']['option']) {
          for (i in json['error']['option']) {
            var element = \$('#input-option' + i.replace('_', '-'));

            if (element.parent().hasClass('input-group')) {
              element.parent().after('<div class=\"text-danger\">' + json['error']['option'][i] + '</div>');
            } else {
              element.after('<div class=\"text-danger\">' + json['error']['option'][i] + '</div>');
            }
          }
        }

        if (json['error']['recurring']) {
          \$('select[name=\\'recurring_id\\']').after('<div class=\"text-danger\">' + json['error']['recurring'] + '</div>');
        }

        // Highlight any found errors
        \$('.text-danger').parent().addClass('has-error');
      }

      if (json['success']) {
        \$('#breadcrumb').after('<div class=\"container alert alert-success alert-dismissible\">' + json['success'] + '<button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button></div>');

        \$('#cart > button').html('<span id=\"cart-total\"><i class=\"fa fa-shopping-cart\"></i> ' + json['total'] + '</span>');

        \$('html, body').animate({ scrollTop: 0 }, 'slow');

        \$('#cart > ul').load('index.php?route=common/cart/info ul li');
      }
    },
        error: function(xhr, ajaxOptions, thrownError) {
            alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
        }
  });
});
//--></script> 
<script type=\"text/javascript\"><!--
\$('.date').datetimepicker({
  language: '";
        // line 523
        echo ($context["datepicker"] ?? null);
        echo "',
  pickTime: false
});

\$('.datetime').datetimepicker({
  language: '";
        // line 528
        echo ($context["datepicker"] ?? null);
        echo "',
  pickDate: true,
  pickTime: true
});

\$('.time').datetimepicker({
  language: '";
        // line 534
        echo ($context["datepicker"] ?? null);
        echo "',
  pickDate: false
});

\$('button[id^=\\'button-upload\\']').on('click', function() {
  var node = this;

  \$('#form-upload').remove();

  \$('body').prepend('<form enctype=\"multipart/form-data\" id=\"form-upload\" style=\"display: none;\"><input type=\"file\" name=\"file\" /></form>');

  \$('#form-upload input[name=\\'file\\']').trigger('click');

  if (typeof timer != 'undefined') {
      clearInterval(timer);
  }

  timer = setInterval(function() {
    if (\$('#form-upload input[name=\\'file\\']').val() != '') {
      clearInterval(timer);

      \$.ajax({
        url: 'index.php?route=tool/upload',
        type: 'post',
        dataType: 'json',
        data: new FormData(\$('#form-upload')[0]),
        cache: false,
        contentType: false,
        processData: false,
        beforeSend: function() {
          \$(node).button('loading');
        },
        complete: function() {
          \$(node).button('reset');
        },
        success: function(json) {
          \$('.text-danger').remove();

          if (json['error']) {
            \$(node).parent().find('input').after('<div class=\"text-danger\">' + json['error'] + '</div>');
          }

          if (json['success']) {
            alert(json['success']);

            \$(node).parent().find('input').val(json['code']);
          }
        },
        error: function(xhr, ajaxOptions, thrownError) {
          alert(thrownError + \"\\r\\n\" + xhr.statusText + \"\\r\\n\" + xhr.responseText);
        }
      });
    }
  }, 500);
});
//--></script> 
<script type=\"text/javascript\"><!--
\$('#review').delegate('.pagination a', 'click', function(e) {
    e.preventDefault();

    \$('#review').fadeOut('slow');

    \$('#review').load(this.href);

    \$('#review').fadeIn('slow');
});

\$('#review').load('index.php?route=product/product/review&product_id=";
        // line 601
        echo ($context["product_id"] ?? null);
        echo "');

\$('#button-review').on('click', function() {
  \$.ajax({
    url: 'index.php?route=product/product/write&product_id=";
        // line 605
        echo ($context["product_id"] ?? null);
        echo "',
    type: 'post',
    dataType: 'json',
    data: \$(\"#form-review\").serialize(),
    beforeSend: function() {
      \$('#button-review').button('loading');
    },
    complete: function() {
      \$('#button-review').button('reset');
    },
    success: function(json) {
      \$('.alert-dismissible').remove();

      if (json['error']) {
        \$('#review').after('<div class=\"alert alert-danger alert-dismissible\"><i class=\"fa fa-exclamation-circle\"></i> ' + json['error'] + '</div>');
      }

      if (json['success']) {
        \$('#review').after('<div class=\"alert alert-success alert-dismissible\"><i class=\"fa fa-check-circle\"></i> ' + json['success'] + '</div>');

        \$('input[name=\\'name\\']').val('');
        \$('textarea[name=\\'text\\']').val('');
        \$('input[name=\\'rating\\']:checked').prop('checked', false);
      }
    }
  });
});

//--></script> 
";
        // line 634
        echo ($context["footer"] ?? null);
        echo " ";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/product/product.twig";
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
        return array (  1502 => 634,  1470 => 605,  1463 => 601,  1393 => 534,  1384 => 528,  1376 => 523,  1295 => 444,  1286 => 439,  1278 => 433,  1275 => 432,  1267 => 426,  1252 => 419,  1245 => 415,  1241 => 414,  1235 => 413,  1229 => 412,  1225 => 410,  1220 => 407,  1216 => 406,  1210 => 405,  1203 => 404,  1199 => 403,  1196 => 402,  1194 => 401,  1191 => 400,  1181 => 399,  1175 => 397,  1172 => 396,  1170 => 395,  1164 => 394,  1158 => 393,  1152 => 389,  1148 => 388,  1142 => 387,  1139 => 386,  1137 => 385,  1130 => 383,  1124 => 379,  1120 => 378,  1114 => 375,  1105 => 368,  1103 => 367,  1091 => 357,  1086 => 354,  1080 => 352,  1071 => 348,  1065 => 345,  1060 => 343,  1047 => 333,  1043 => 332,  1035 => 327,  1031 => 326,  1021 => 321,  1017 => 319,  1015 => 318,  1011 => 317,  1006 => 314,  1003 => 313,  998 => 310,  991 => 308,  982 => 305,  978 => 304,  975 => 303,  971 => 302,  964 => 298,  960 => 296,  956 => 295,  952 => 293,  950 => 292,  946 => 291,  942 => 289,  936 => 287,  933 => 286,  927 => 284,  925 => 283,  921 => 282,  903 => 266,  892 => 264,  888 => 263,  883 => 260,  879 => 258,  873 => 257,  866 => 255,  863 => 254,  856 => 253,  851 => 252,  847 => 251,  843 => 250,  840 => 249,  838 => 248,  829 => 246,  821 => 245,  810 => 239,  804 => 236,  800 => 235,  795 => 233,  792 => 232,  786 => 230,  784 => 229,  780 => 227,  774 => 223,  763 => 221,  759 => 220,  755 => 219,  750 => 216,  747 => 215,  738 => 213,  725 => 207,  718 => 205,  711 => 204,  708 => 203,  695 => 197,  688 => 195,  681 => 194,  678 => 193,  665 => 187,  658 => 185,  651 => 184,  648 => 183,  640 => 180,  632 => 179,  628 => 178,  621 => 177,  618 => 176,  606 => 173,  600 => 172,  593 => 171,  590 => 170,  578 => 167,  572 => 166,  565 => 165,  562 => 164,  557 => 161,  549 => 159,  542 => 158,  540 => 157,  535 => 156,  519 => 155,  513 => 154,  509 => 152,  503 => 151,  499 => 150,  492 => 149,  489 => 148,  484 => 145,  477 => 143,  470 => 142,  468 => 141,  461 => 140,  457 => 139,  453 => 138,  447 => 137,  441 => 136,  434 => 135,  432 => 134,  429 => 133,  422 => 128,  414 => 126,  407 => 125,  405 => 124,  401 => 123,  383 => 122,  377 => 121,  373 => 119,  369 => 118,  365 => 117,  361 => 116,  354 => 115,  352 => 114,  349 => 113,  344 => 112,  342 => 111,  335 => 106,  327 => 104,  325 => 103,  318 => 102,  308 => 100,  306 => 99,  300 => 95,  296 => 94,  293 => 93,  282 => 91,  277 => 90,  274 => 89,  266 => 87,  263 => 86,  255 => 84,  253 => 83,  250 => 82,  248 => 81,  243 => 80,  235 => 78,  229 => 76,  226 => 75,  224 => 74,  220 => 72,  212 => 69,  203 => 67,  199 => 65,  192 => 62,  188 => 61,  185 => 60,  183 => 59,  178 => 57,  172 => 53,  167 => 51,  164 => 50,  151 => 47,  148 => 46,  143 => 45,  140 => 44,  130 => 42,  128 => 41,  119 => 36,  106 => 33,  103 => 32,  98 => 31,  95 => 30,  85 => 28,  83 => 27,  79 => 25,  77 => 24,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/product/product.twig", "");
    }
}
