<div class="mod-tad-meeting">
    <{$toolbar|default:''}>

    <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
</div>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        if (window.bootstrap && bootstrap.Tooltip) {
            //僅初始化模組內的提示框，避免影響佈景與其他區塊
            document.querySelectorAll('.mod-tad-meeting [data-bs-toggle="tooltip"]').forEach(function (el) {
                new bootstrap.Tooltip(el, { customClass: 'tm-tooltip' });
            });
        }
    });
</script>
