<div class="tm-page-header">
    <h2 class="my">
        <{$tad_meeting_title|default:''|escape}>
    </h2>
    <{if $tad_meeting_adm or $create_meeting}>
        <div class="tm-page-header-actions" role="group" aria-label="<{$smarty.const._TAD_FUNCTION}>">
            <a href="javascript:delete_tad_meeting_func(<{$tad_meeting_sn|default:''}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$tad_meeting_title|default:''|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?op=tad_meeting_form&tad_meeting_sn=<{$tad_meeting_sn|default:''}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$tad_meeting_title|default:''|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?op=tad_meeting_form" class="btn btn-primary" aria-label="<{$smarty.const._MD_TADMEETIN_ADD_MEETING}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_MEETING}></a>
        </div>
    <{/if}>
</div>

<!--相關補充說明-->
<{if $tad_meeting_note|default:false}>
    <div class="tm-note-box">
        <{$tad_meeting_note|default:''}>
    </div>
<{/if}>

<!-- 判斷目前使用者是否有：觀看會議內容 -->
<{if $view_meeting|default:false}>
    <div class="tm-meta-grid" aria-label="<{$tad_meeting_title|default:''|escape}>">
        <div class="tm-meta-item">
            <span class="tm-meta-label"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_CATE_SN}></span>
            <span class="tm-meta-value"><{$tad_meeting_cate_sn_title|default:''|escape}></span>
        </div>
        <div class="tm-meta-item">
            <span class="tm-meta-label"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATETIME}></span>
            <span class="tm-meta-value"><{$tad_meeting_datetime|default:''|escape}></span>
        </div>
        <div class="tm-meta-item">
            <span class="tm-meta-label"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_PLACE}></span>
            <span class="tm-meta-value"><{$tad_meeting_place|default:''|escape}></span>
        </div>
        <div class="tm-meta-item">
            <span class="tm-meta-label"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_CHAIRMAN}></span>
            <span class="tm-meta-value"><{$tad_meeting_chairman|default:''|escape}></span>
        </div>
    </div>

    <div class="tm-download-bar">
        <div class="tm-orderby-hint"><{$orderby|default:''|escape}></div>
        <div class="tm-download-actions">
            <span class="tm-orderby-hint"><{$smarty.const._MD_TADMEETIN_DOWNLOAD}></span>
            <a href="pdf.php?tad_meeting_sn=<{$tad_meeting_sn|default:''}>" class="btn btn-danger" aria-label="<{$smarty.const._MD_TADMEETIN_DOWNLOAD_PDF}>：<{$tad_meeting_title|default:''|escape}>"><i class="fa fa-file-pdf" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_DOWNLOAD_PDF}></a>
            <a href="word.php?tad_meeting_sn=<{$tad_meeting_sn|default:''}>" class="btn btn-primary" aria-label="<{$smarty.const._MD_TADMEETIN_DOWNLOAD_WORD}>：<{$tad_meeting_title|default:''|escape}>"><i class="fa fa-file-word" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_DOWNLOAD_WORD}></a>
        </div>
    </div>

    <!--列出所有資料-->
    <{include file="$xoops_rootpath/modules/tad_meeting/templates/sub_data_list.tpl"}>

<{/if}>

<!-- 判斷目前使用者是否有：填寫會議內容 -->
<{if $post_meeting|default:false}>
    <{include file="$xoops_rootpath/modules/tad_meeting/templates/sub_data_edit_form.tpl"}>
<{/if}>
