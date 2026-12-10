<{if $all_data_content|default:false}>
    <{if $tad_meeting_adm or $create_meeting}>
        <{$delete_tad_meeting_data_func|default:''}>
    <{/if}>

    <{if $tad_meeting_adm or $sort_meeting}>
        <{$tad_meeting_data_jquery_ui|default:''}>
        <script type="text/javascript">
            $(document).ready(function(){
                $("#tad_meeting_data_sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
                    var order = $(this).sortable("serialize");
                    $.post("<{$xoops_url}>/modules/tad_meeting/tad_meeting_data_save_sort.php", order + "&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''}>", function(theResponse){
                        $("#tad_meeting_data_save_msg").html(theResponse);
                    });
                }
                });
            });
        </script>
    <{/if}>

    <div id="tad_meeting_data_save_msg"></div>

    <div id="tad_meeting_data_sort" class="bg-white" style="padding: 2.14286rem 1.42857rem; margin: 2.14286rem 0rem; box-shadow: 0rem 0rem 0.71429rem gray;">
        <{foreach from=$all_data_content item=data}>
            <div id="tr_<{$data.tad_meeting_data_sn}>">
                <!--報告標題-->
                <div class="pull-right float-right pull-end" style="font-size: 0.9rem; color: #244c80;">
                    <div class="text-right text-end">
                        <!--處室-->
                        <{$data.tad_meeting_data_unit}>
                        <!--職務-->
                        <{$data.tad_meeting_data_job}>
                        <!--報告者-->
                        <{$data.tad_meeting_data_uid_name}>
                    </div>
                    <div class="text-right text-end">
                        <{$data.tad_meeting_data_date}>
                    </div>
                </div>
                <h3 class="my">
                    <{$data.number2chinese}><{$smarty.const._MD_TADMEETIN_COMMA}><{$data.tad_meeting_data_title}>
                </h3>

                <div style="line-height: 1.8; padding: 0.71429rem 0rem 0rem 3.42857rem;">
<{if $data.tad_meeting_data_content_html|default:false}>
                        <{$data.tad_meeting_data_content_html}>
                    <{else}>
                        <{$smarty.const._MD_TADMEETIN_NONE}>
                    <{/if}>
                    <{if $tad_meeting_adm or $now_uid==$data.tad_meeting_data_uid}>
                        <div class="text-right text-end">
                            <a href="javascript:delete_tad_meeting_data_func(<{$data.tad_meeting_data_sn}>);" class="btn btn-sm btn-xs btn-danger" aria-label="<{$smarty.const._TAD_DEL}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$tad_meeting_sn|default:''}>&tad_meeting_data_sn=<{$data.tad_meeting_data_sn}>#tad_meeting_data_form" class="btn btn-sm btn-xs btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                            <{if $sort_meeting|default:false}>
                                <img src="<{$xoops_url}>/modules/tadtools/treeTable/images/updown_s.png" style="cursor: s-resize;margin:0rem 0.28571rem;" alt="<{$smarty.const._TAD_SORTABLE}>">
                            <{/if}>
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
        <div class="jumbotron bg-light p-5 rounded-lg m-3 text-center">
            <h3><{$smarty.const._TAD_EMPTY}></h3>
        </div>
    <{/if}>
<{/if}>
