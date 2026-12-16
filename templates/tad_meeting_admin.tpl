<div class="container-fluid mod-tad-meeting mod-tad-meeting-admin">
    <div class="row g-3">
        <div class="col-lg-3">
            <div class="tm-panel">
                <div id="save_msg" role="status" aria-live="polite"></div>
                <{$ztree_code|default:''}>

                <div class="d-grid gap-2 mt-3">
                    <a href="main.php?op=tad_meeting_cate_form" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD_CATE}></a>
                </div>
            </div>

            <{if $tad_meeting_cate_sn > 0}>
                <div class="tm-panel">
                    <div class="tm-panel-title"><{$cate.tad_meeting_cate_title|default:''|escape}></div>
                    <ol class="tm-perm-list">
                        <li><{$smarty.const._MA_TADMEETIN_CAN_ACCESS_GROUPS}>：<{$view_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_CREATE_GROUPS}>：<{$create_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_POST_GROUPS}>：<{$post_meeting_txt|default:''|escape}></li>
                        <li><{$smarty.const._MA_TADMEETIN_CAN_SORT_GROUPS}>：<{$sort_meeting_txt|default:''|escape}></li>
                    </ol>
                </div>
            <{/if}>
        </div>
        <div class="col-lg-9">
            <div class="tm-page-header">
                <{if $tad_meeting_cate_sn > 0}>
                    <h1 class="my"><{$cate.tad_meeting_cate_title|default:''|escape}></h1>
                    <div class="tm-page-header-actions">
                        <{if $cate_count.$tad_meeting_cate_sn|default:0 > 0}>
                            <span class="d-inline-block" title="<{$cate_count.$tad_meeting_cate_sn|escape}>">
                                <span class="btn btn-danger disabled" aria-disabled="true" aria-describedby="tm-del-disabled-hint"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></span>
                            </span>
                            <span id="tm-del-disabled-hint" class="tm-disabled-hint">(<{$cate_count.$tad_meeting_cate_sn|escape}>)</span>
                        <{else}>
                            <a href="javascript:delete_tad_meeting_cate_func(<{$cate.tad_meeting_cate_sn|default:''|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                        <{/if}>
                        <a href="main.php?op=tad_meeting_cate_form&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                        <a href="main.php?op=tad_meeting_form&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>" class="btn btn-primary" aria-label="<{$smarty.const._MD_TADMEETIN_ADD_MEETING}>：<{$cate.tad_meeting_cate_title|default:''|escape}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_MEETING}></a>
                    </div>
                <{elseif $now_op=="tad_meeting_cate_form"}>
                    <h1 class="my"><{$smarty.const._TAD_ADD_CATE}></h1>
                <{else}>
                    <h1 class="my"><{$smarty.const._MA_TADMEETIN_ALL_MEETING}></h1>
                <{/if}>
            </div>

            <{if $now_op=="tad_meeting_cate_form"}>
                <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
            <{elseif $now_op=="tad_meeting_form"}>
                <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
            <{elseif $now_op=="list_tad_meeting"}>
                <{include file="$xoops_rootpath/modules/tad_meeting/templates/op_`$now_op`.tpl"}>
            <{else}>
                <div class="tm-empty-state">
                    <h2><{$smarty.const._TAD_EMPTY}></h2>
                </div>
            <{/if}>
        </div>
    </div>
</div>
