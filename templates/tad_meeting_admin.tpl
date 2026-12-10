<div class="container-fluid">
    <div class="row">
        <div class="col-sm-3">
            <div id="save_msg" role="status" aria-live="polite"></div>
            <{$ztree_code|default:''}>

            <div class="d-grid gap-2">
                <a href="main.php?op=tad_meeting_cate_form" class="btn btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD_CATE}></a>
            </div>

            <{if $tad_meeting_cate_sn > 0}>
                <div class="alert alert-info" style="margin-top: 1.42857rem;">
                    <p class="fw-bold"><{$cate.tad_meeting_cate_title|default:''|escape}></p>
                    <ol>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_ACCESS_GROUPS}>: <{$view_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_CREATE_GROUPS}>: <{$create_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_POST_GROUPS}>: <{$post_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_SORT_GROUPS}>: <{$sort_meeting_txt|default:''|escape}></li>
                    </ol>
                </div>
            <{/if}>
        </div>
        <div class="col-sm-9">
            <div class="alert alert-success">
                <{if $tad_meeting_cate_sn > 0}>
                    <div class="row">
                        <div class="col-sm-4">
                            <h1 class="my"><{$cate.tad_meeting_cate_title|default:''|escape}></h1>
                        </div>
                        <div class="col-sm-8 text-end">
                            <div style="margin-top: 0.71429rem;">
                                <{if $cate_count.$tad_meeting_cate_sn|default:0 > 0}><span class="btn btn-danger disabled" aria-disabled="true"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></span><{else}><a href="javascript:delete_tad_meeting_cate_func(<{$cate.tad_meeting_cate_sn|default:''|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a><{/if}>
                                <a href="main.php?op=tad_meeting_cate_form&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                <a href="main.php?op=tad_meeting_form&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>" class="btn btn-info" aria-label="<{$smarty.const._TAD_ADD}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
                            </div>
                        </div>
                    </div>
                <{else}>
                    <h1 class="my"><{$smarty.const._MA_TADMEETIN_ALL_MEETING}></h1>
                <{/if}>
            </div>

            <{if $now_op=="tad_meeting_cate_form"}>
                <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
            <{elseif $now_op=="tad_meeting_form"}>
                <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
            <{elseif $now_op=="list_tad_meeting"}>
                <form action="main.php" method="post">
                    <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
                </form>
            <{else}>
                <div class="alert alert-danger text-center">
                    <h2><{$smarty.const._TAD_EMPTY}></h2>
                </div>
            <{/if}>
        </div>
    </div>
</div>