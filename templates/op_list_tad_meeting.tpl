<div class="tm-list-header">
    <div class="tm-list-title-group">
        <h2 id="tad-meeting-list-caption" class="my"><{$smarty.const._MD_TADMEETIN_INDEX}></h2>
        <span class="tm-count-badge"><{$meeting_count|default:0|escape}></span>
    </div>
    <{if ($tad_meeting_adm|default:false or $create_meeting|default:false) and !($tm_in_admin|default:false and $tad_meeting_cate_sn|default:0 > 0)}>
        <div>
            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?op=tad_meeting_form&tad_meeting_cate_sn=<{$tad_meeting_cate_sn|default:''|escape:'url'}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_MEETING}></a>
        </div>
    <{/if}>
</div>

<{if $all_content|default:false}>
    <div id="tad_meeting_save_msg" role="status" aria-live="polite"></div>
    <div class="tm-table-region" tabindex="0" role="region" aria-labelledby="tad-meeting-list-caption">
        <table class="table tm-table"
            data-toggle="table"
            data-pagination="true"
            data-page-size="20"
            data-page-list="[10, 20, 50, 100, All]"
            data-search="true"
            data-mobile-responsive="true"
            data-sticky-header="true">
            <caption class="visually-hidden"><{$smarty.const._MD_TADMEETIN_NAME}></caption>
            <thead>
                <tr>
                    <th scope="col" data-sortable="true">
                        <!--會議名稱-->
                        <{$smarty.const._MD_TADMEETIN_TAD_MEETING_TITLE}>
                    </th>
                    <th scope="col" data-sortable="true">
                        <!--會議類別-->
                        <{$smarty.const._MD_TADMEETIN_TAD_MEETING_CATE_SN}>
                    </th>
                    <th class="c" scope="col" data-sortable="true">
                        <!--開會日期-->
                        <{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATETIME}>
                    </th>
                    <th class="c" scope="col" data-sortable="true">
                        <!--會議地點-->
                        <{$smarty.const._MD_TADMEETIN_TAD_MEETING_PLACE}>
                    </th>
                    <th class="c" scope="col" data-sortable="true">
                        <!--會議主席-->
                        <{$smarty.const._MD_TADMEETIN_TAD_MEETING_CHAIRMAN}>
                    </th>
                    <{if $tad_meeting_adm|default:false}>
                        <th class="c" scope="col" data-sortable="false"><{$smarty.const._TAD_FUNCTION}></th>
                    <{/if}>
                </tr>
            </thead>

            <tbody id="tad_meeting_sort">
                <{foreach from=$all_content item=data}>
                    <tr id="tr_<{$data.tad_meeting_sn|escape}>">
                        <td>
                            <!--會議名稱-->
                            <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$data.tad_meeting_sn|escape:'url'}>"><{$data.tad_meeting_title|escape}></a>
                        </td>

                        <td>
                            <!--會議類別-->
                            <{if $tad_meeting_adm|default:false}>
                                <a href="<{$xoops_url}>/modules/tad_meeting/admin/main.php?tad_meeting_cate_sn=<{$data.tad_meeting_cate_sn|escape:'url'}>"><{$data.tad_meeting_cate_title|escape}></a>
                            <{else}>
                                <{$data.tad_meeting_cate_title|escape}>
                            <{/if}>
                        </td>

                        <td class="c n">
                            <!--開會日期-->
                            <{$data.tad_meeting_datetime|escape}>
                        </td>

                        <td class="c">
                            <!--會議地點-->
                            <{$data.tad_meeting_place|escape}>
                        </td>

                        <td class="c">
                            <!--會議主席-->
                            <{$data.tad_meeting_chairman|escape}>
                        </td>

                        <{if $tad_meeting_adm|default:false}>
                            <td class="c">
                                <div class="tm-action-cell">
                                    <a href="javascript:delete_tad_meeting_func(<{$data.tad_meeting_sn|escape}>);" class="btn btn-danger" aria-label="<{$smarty.const._TAD_DEL}>：<{$data.tad_meeting_title|escape}>"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></a>
                                    <a href="<{$xoops_url}>/modules/tad_meeting/index.php?op=tad_meeting_form&tad_meeting_sn=<{$data.tad_meeting_sn|escape:'url'}>" class="btn btn-warning" aria-label="<{$smarty.const._TAD_EDIT}>：<{$data.tad_meeting_title|escape}>"><i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}></a>
                                </div>
                            </td>
                        <{/if}>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    </div>
<{else}>
    <div class="tm-empty-state">
        <h3><{$smarty.const._TAD_EMPTY}></h3>
    </div>
<{/if}>
