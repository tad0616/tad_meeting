<{if $all_data_content|default:false}>
    <{if $tad_meeting_adm or $sort_meeting}>
        <{$tad_meeting_data_jquery_ui|default:''}>
        <script type="text/javascript">
            $(document).ready(function(){
                function tadMeetingSaveSort(order) {
                    $.post("<{$xoops_url}>/modules/tad_meeting/tad_meeting_data_save_sort.php", order + "&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>&XOOPS_TOKEN_REQUEST=<{$sort_token|default:''|escape:'url'}>", function(theResponse){
                        $("#tad_meeting_data_save_msg").html(theResponse);
                    });
                }
                $("#tad_meeting_data_sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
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

    <div id="tad_meeting_data_sort" class="bg-white" style="padding: 2.14286rem 1.42857rem; margin: 2.14286rem 0rem; box-shadow: 0rem 0rem 0.71429rem gray;">
        <{foreach from=$all_data_content item=data}>
            <div id="tr_<{$data.tad_meeting_data_sn|escape}>">
                <!--報告標題-->
                <div class="float-end" style="font-size: 0.9rem; color: #244c80;">
                    <div class="text-end">
                        <!--處室-->
                        <{$data.tad_meeting_data_unit|escape}>
                        <!--職務-->
                        <{$data.tad_meeting_data_job|escape}>
                        <!--報告者-->
                        <{$data.tad_meeting_data_uid_name|escape}>
                    </div>
                    <div class="text-end">
                        <{$data.tad_meeting_data_date|escape}>
                    </div>
                </div>
                <h3 class="my">
                    <{$data.number2chinese|escape}><{$smarty.const._MD_TADMEETIN_COMMA}><{$data.tad_meeting_data_title|escape}>
                </h3>

                <div style="line-height: 1.8; padding: 0.71429rem 0rem 0rem 3.42857rem;">
<{if $data.tad_meeting_data_content_html|default:false}>
                        <{$data.tad_meeting_data_content_html}>
                    <{else}>
                        <{$smarty.const._MD_TADMEETIN_NONE}>
                    <{/if}>
                    <{if $tad_meeting_adm or $now_uid==$data.tad_meeting_data_uid}>
                        <div class="text-end">
                            <a href="javascript:delete_tad_meeting_data_func(<{$data.tad_meeting_data_sn|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$data.tad_meeting_data_title|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$tad_meeting_sn|default:''|escape:'url'}>&tad_meeting_data_sn=<{$data.tad_meeting_data_sn|escape:'url'}>#tad_meeting_data_form" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$data.tad_meeting_data_title|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                        </div>
                    <{/if}>
                    <{if $sort_meeting|default:false}>
                        <div class="text-end">
                            <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" style="cursor: s-resize;margin:0rem 0.28571rem;" alt="" aria-hidden="true">
                            <button type="button" class="btn btn-secondary tad-meeting-move" data-dir="up" aria-label="<{$smarty.const._TAD_SORTABLE}> ↑：<{$data.tad_meeting_data_title|escape}>">↑</button>
                            <button type="button" class="btn btn-secondary tad-meeting-move" data-dir="down" aria-label="<{$smarty.const._TAD_SORTABLE}> ↓：<{$data.tad_meeting_data_title|escape}>">↓</button>
                        </div>
                    <{/if}>
                    <{$data.list_file}>
                </div>
                <hr>
            </div>
        <{/foreach}>
    </div>
<{else}>
    <{if $tad_meeting_adm or $create_meeting}>
        <div class="bg-light p-5 rounded-3 m-3 text-center">
            <h3><{$smarty.const._TAD_EMPTY}></h3>
        </div>
    <{/if}>
<{/if}>
