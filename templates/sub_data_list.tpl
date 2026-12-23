<{if $all_data_content|default:false}>
    <{if $tad_meeting_adm or $sort_meeting}>
        <{$tad_meeting_data_jquery_ui|default:''}>
        <script type="text/javascript">
            $(document).ready(function(){
                function tadMeetingSaveSort(order) {
                    $.post("<{$xoops_url}>/modules/tad_meeting/tad_meeting_data_save_sort.php", order + "&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>&XOOPS_TOKEN_REQUEST=<{$sort_token|default:''|escape:'url'}>", function(theResponse){
                        $("#tad_meeting_data_save_msg").html(theResponse);
                        $("#tad_meeting_reset_sort").removeClass("d-none");
                    });
                }
                //只允許拖曳排序圖示，避免整段內容無法選取、複製或點選連結
                $("#tad_meeting_data_sort").sortable({ handle: ".tad-meeting-drag", opacity: 0.6, cursor: "move", update: function() {
                    tadMeetingSaveSort($(this).sortable("serialize"));
                }
                });
                //鍵盤排序替代：上移／下移按鈕
                $(".tad-meeting-move").on("click", function(){
                    var item = $(this).closest("[id^='tr_']");
                    if ($(this).data("dir") === "up") {
                        item.prev("[id^='tr_']").before(item);
                    } else {
                        item.next("[id^='tr_']").after(item);
                    }
                    var order = $("#tad_meeting_data_sort > [id^='tr_']").map(function(){
                        return "tr[]=" + this.id.replace("tr_", "");
                    }).get().join("&");
                    tadMeetingSaveSort(order);
                    $(this).focus();
                });
            });
        </script>
    <{/if}>

    <div id="tad_meeting_data_save_msg" role="status" aria-live="polite"></div>

    <{if $auto_sort|default:false and $sort_meeting|default:false}>
        <form action="index.php" method="post" id="tad_meeting_reset_sort" class="text-end mb-3<{if !$manual_sort|default:false}> d-none<{/if}>">
            <input type="hidden" name="op" value="reset_tad_meeting_sort">
            <input type="hidden" name="tad_meeting_sn" value="<{$tad_meeting_sn|default:''|escape}>">
            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$sort_token|default:''|escape}>">
            <button type="submit" class="btn btn-secondary"><{$smarty.const._MD_TADMEETIN_RESET_SORT}></button>
        </form>
    <{/if}>

    <div id="tad_meeting_data_sort" class="tm-report-list">
        <{foreach from=$all_data_content item=data}>
            <article id="tr_<{$data.tad_meeting_data_sn|escape}>" class="tm-report-item">
                <div class="tm-report-head">
                    <h3 class="my">
                        <{$data.number2chinese|escape}><{$smarty.const._MD_TADMEETIN_COMMA}><{$data.tad_meeting_data_title|escape}>
                    </h3>
                    <div class="tm-report-meta">
                        <div>
                            <{$data.tad_meeting_data_unit|escape}>
                            <{$data.tad_meeting_data_job|escape}>
                            <{$data.tad_meeting_data_uid_name|escape}>
                        </div>
                        <div><{$data.tad_meeting_data_date|escape}></div>
                    </div>
                </div>

                <div class="tm-report-body">
                    <{if $data.tad_meeting_data_content_html|default:false}>
                        <{$data.tad_meeting_data_content_html}>
                    <{else}>
                        <{$smarty.const._MD_TADMEETIN_NONE}>
                    <{/if}>
                    <{$data.list_file}>
                </div>

                <{if $tad_meeting_adm or $now_uid==$data.tad_meeting_data_uid or $sort_meeting|default:false}>
                    <div class="tm-report-actions">
                        <{if $sort_meeting|default:false}>
                            <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" class="tad-meeting-drag" style="cursor: move;" alt="" aria-hidden="true">
                            <button type="button" class="btn btn-secondary tad-meeting-move" data-dir="up" aria-label="<{$smarty.const._TAD_SORTABLE}> ↑：<{$data.tad_meeting_data_title|escape}>">↑</button>
                            <button type="button" class="btn btn-secondary tad-meeting-move" data-dir="down" aria-label="<{$smarty.const._TAD_SORTABLE}> ↓：<{$data.tad_meeting_data_title|escape}>">↓</button>
                        <{/if}>
                        <{if $tad_meeting_adm or $now_uid==$data.tad_meeting_data_uid}>
                            <a href="javascript:delete_tad_meeting_data_func(<{$data.tad_meeting_data_sn|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$data.tad_meeting_data_title|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$tad_meeting_sn|default:''|escape:'url'}>&tad_meeting_data_sn=<{$data.tad_meeting_data_sn|escape:'url'}>#tad_meeting_data_form" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$data.tad_meeting_data_title|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                        <{/if}>
                    </div>
                <{/if}>
            </article>
        <{/foreach}>
    </div>
<{else}>
    <{if $tad_meeting_adm or $create_meeting}>
        <div class="tm-empty-state">
            <h3><{$smarty.const._TAD_EMPTY}></h3>
        </div>
    <{/if}>
<{/if}>
