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

/* electronic/template/account/account.twig */
class __TwigTemplate_e01aff5712cf51332b8f1da3889277f2 extends Template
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
<div id=\"account-account\">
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
        echo "    <div id=\"content\" class=\"section\">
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
        echo "      
          <h3>";
        // line 33
        echo ($context["text_my_account"] ?? null);
        echo "</h3>
            <ul class=\"list-unstyled\">
              <li><a href=\"";
        // line 35
        echo ($context["edit"] ?? null);
        echo "\">";
        echo ($context["text_edit"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 36
        echo ($context["password"] ?? null);
        echo "\">";
        echo ($context["text_password"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 37
        echo ($context["address"] ?? null);
        echo "\">";
        echo ($context["text_address"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 38
        echo ($context["wishlist"] ?? null);
        echo "\">";
        echo ($context["text_wishlist"] ?? null);
        echo "</a></li>
            </ul>
            ";
        // line 40
        if (($context["credit_cards"] ?? null)) {
            // line 41
            echo "            <h2>";
            echo ($context["text_credit_card"] ?? null);
            echo "</h2>
            <ul class=\"list-unstyled\">
              ";
            // line 43
            $context['_parent'] = $context;
            $context['_seq'] = twig_ensure_traversable(($context["credit_cards"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["credit_card"]) {
                // line 44
                echo "              <li><a href=\"";
                echo twig_get_attribute($this->env, $this->source, $context["credit_card"], "href", [], "any", false, false, false, 44);
                echo "\">";
                echo twig_get_attribute($this->env, $this->source, $context["credit_card"], "name", [], "any", false, false, false, 44);
                echo "</a></li>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_iterated'], $context['_key'], $context['credit_card'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            echo "            </ul>
            ";
        }
        // line 48
        echo "              <hr>
            <h3>";
        // line 49
        echo ($context["text_my_orders"] ?? null);
        echo "</h3>
            <ul class=\"list-unstyled\">
              <li><a href=\"";
        // line 51
        echo ($context["order"] ?? null);
        echo "\">";
        echo ($context["text_order"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 52
        echo ($context["download"] ?? null);
        echo "\">";
        echo ($context["text_download"] ?? null);
        echo "</a></li>
              ";
        // line 53
        if (($context["reward"] ?? null)) {
            // line 54
            echo "              <li><a href=\"";
            echo ($context["reward"] ?? null);
            echo "\">";
            echo ($context["text_reward"] ?? null);
            echo "</a></li>
              ";
        }
        // line 56
        echo "              <li><a href=\"";
        echo ($context["return"] ?? null);
        echo "\">";
        echo ($context["text_return"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 57
        echo ($context["transaction"] ?? null);
        echo "\">";
        echo ($context["text_transaction"] ?? null);
        echo "</a></li>
              <li><a href=\"";
        // line 58
        echo ($context["recurring"] ?? null);
        echo "\">";
        echo ($context["text_recurring"] ?? null);
        echo "</a></li>
            </ul>
              <hr>
            <h3>";
        // line 61
        echo ($context["text_my_affiliate"] ?? null);
        echo "</h3>
            <ul class=\"list-unstyled\">
              ";
        // line 63
        if ( !($context["tracking"] ?? null)) {
            // line 64
            echo "              <li><a href=\"";
            echo ($context["affiliate"] ?? null);
            echo "\">";
            echo ($context["text_affiliate_add"] ?? null);
            echo "</a></li>
              ";
        } else {
            // line 66
            echo "              <li><a href=\"";
            echo ($context["affiliate"] ?? null);
            echo "\">";
            echo ($context["text_affiliate_edit"] ?? null);
            echo "</a></li>
              <li><a href=\"";
            // line 67
            echo ($context["tracking"] ?? null);
            echo "\">";
            echo ($context["text_tracking"] ?? null);
            echo "</a></li>
              ";
        }
        // line 69
        echo "            </ul>
              <hr>
            <h3>";
        // line 71
        echo ($context["text_my_newsletter"] ?? null);
        echo "</h3>
            <ul class=\"list-unstyled\">
              <li><a href=\"";
        // line 73
        echo ($context["newsletter"] ?? null);
        echo "\">";
        echo ($context["text_newsletter"] ?? null);
        echo "</a></li>
            </ul>

        </div> <!-- /end class container -->
    </div><!-- /end section --> 
    ";
        // line 78
        if (($context["content_bottom"] ?? null)) {
            // line 79
            echo "    <div class=\"section\">
      <div class=\"container\">
        <div class=\"col-sm-12\">";
            // line 81
            echo ($context["content_bottom"] ?? null);
            echo "</div>
      </div>
    </div>
    ";
        }
        // line 85
        echo "<!-- /end id -->
</div>
<script type=\"text/javascript\"><!--
// Sort the custom fields
\$('.form-group[data-sort]').detach().each(function() {
  if (\$(this).attr('data-sort') >= 0 && \$(this).attr('data-sort') <= \$('.form-group').length) {
    \$('.form-group').eq(\$(this).attr('data-sort')).before(this);
  }

  if (\$(this).attr('data-sort') > \$('.form-group').length) {
    \$('.form-group:last').after(this);
  }

  if (\$(this).attr('data-sort') == \$('.form-group').length) {
    \$('.form-group:last').after(this);
  }

  if (\$(this).attr('data-sort') < -\$('.form-group').length) {
    \$('.form-group:first').before(this);
  }
});
//--></script>
<script type=\"text/javascript\"><!--
\$('button[id^=\\'button-custom-field\\']').on('click', function() {
  var element = this;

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
          \$(element).button('loading');
        },
        complete: function() {
          \$(element).button('reset');
        },
        success: function(json) {
          \$(element).parent().find('.text-danger').remove();

          if (json['error']) {
            \$(element).parent().find('input').after('<div class=\"text-danger\">' + json['error'] + '</div>');
          }

          if (json['success']) {
            alert(json['success']);

            \$(element).parent().find('input').val(json['code']);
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
\$('.date').datetimepicker({
  language: '";
        // line 162
        echo ($context["datepicker"] ?? null);
        echo "',
  pickTime: false
});

\$('.datetime').datetimepicker({
  language: '";
        // line 167
        echo ($context["datepicker"] ?? null);
        echo "',
  pickDate: true,
  pickTime: true
});

\$('.time').datetimepicker({
  language: '";
        // line 173
        echo ($context["datepicker"] ?? null);
        echo "',
  pickDate: false
});
//--></script>
";
        // line 177
        echo ($context["footer"] ?? null);
        echo " 
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "electronic/template/account/account.twig";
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
        return array (  373 => 177,  366 => 173,  357 => 167,  349 => 162,  270 => 85,  263 => 81,  259 => 79,  257 => 78,  247 => 73,  242 => 71,  238 => 69,  231 => 67,  224 => 66,  216 => 64,  214 => 63,  209 => 61,  201 => 58,  195 => 57,  188 => 56,  180 => 54,  178 => 53,  172 => 52,  166 => 51,  161 => 49,  158 => 48,  154 => 46,  143 => 44,  139 => 43,  133 => 41,  131 => 40,  124 => 38,  118 => 37,  112 => 36,  106 => 35,  101 => 33,  98 => 32,  90 => 28,  88 => 27,  84 => 25,  77 => 21,  73 => 19,  71 => 18,  64 => 13,  53 => 11,  49 => 10,  37 => 1,);
    }

    public function getSourceContext()
    {
        return new Source("", "electronic/template/account/account.twig", "");
    }
}
