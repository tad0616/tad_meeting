<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" class="">
    <div class="row" style="margin: 10px 0px;">
        <div class="col-sm-4">
            <!--分類標題-->
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label text-sm-end" for="tad_meeting_cate_title">
                    <{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_TITLE}>
                </label>
                <div class="col-sm-9">
                    <input type="text" name="tad_meeting_cate_title" id="tad_meeting_cate_title" class="form-control validate[required]" value="<{$tad_meeting_cate_title|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_TITLE}>">
                </div>
            </div>

            <!--父分類-->
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label text-sm-end" for="tad_meeting_cate_parent_sn">
                    <{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_PARENT_SN}>
                </label>
                <div class="col-sm-9">
                    <select name="tad_meeting_cate_parent_sn" id="tad_meeting_cate_parent_sn" class="form-select">
                        <option value="0" <{if ($tad_meeting_cate_parent_sn|default:0) == 0}>selected<{/if}>><{$smarty.const._MA_TADMEETIN_TOP_CATE}></option>
                        <{foreach from=$parent_cate_options|default:[] item=pcate}>
                            <option value="<{$pcate.tad_meeting_cate_sn|escape}>" <{if ($tad_meeting_cate_parent_sn|default:0) == $pcate.tad_meeting_cate_sn}>selected<{/if}>><{$pcate.tad_meeting_cate_title|escape}></option>
                        <{/foreach}>
                    </select>
                </div>
            </div>

            <!--分類說明-->
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label text-sm-end" for="tad_meeting_cate_desc">
                    <{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_DESC}>
                </label>
                <div class="col-sm-9">
                    <input type="text" name="tad_meeting_cate_desc" id="tad_meeting_cate_desc" class="form-control" value="<{$tad_meeting_cate_desc|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_DESC}>">
                </div>
            </div>

            <!--分類排序-->
            <div class="row mb-3">
                <label class="col-sm-3 col-form-label text-sm-end" for="tad_meeting_cate_sort">
                    <{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_SORT}>
                </label>
                <div class="col-sm-9">
                    <input type="text" name="tad_meeting_cate_sort" id="tad_meeting_cate_sort" class="form-control" value="<{$tad_meeting_cate_sort|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_SORT}>">
                </div>
            </div>

            <!--狀態-->
            <div class="row mb-3">
                <div class="col-sm-3 col-form-label text-sm-end" id="tad_meeting_cate_enable_label">
                    <{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_ENABLE}>
                </div>
                <div class="col-sm-9" role="group" aria-labelledby="tad_meeting_cate_enable_label">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tad_meeting_cate_enable" id="tad_meeting_cate_enable_1" value="1" <{if $tad_meeting_cate_enable =="1"}>checked<{/if}>>
                        <label class="form-check-label" for="tad_meeting_cate_enable_1"><{$smarty.const._YES}></label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tad_meeting_cate_enable" id="tad_meeting_cate_enable_0" value="0" <{if $tad_meeting_cate_enable !="1"}>checked<{/if}>>
                        <label class="form-check-label" for="tad_meeting_cate_enable_0"><{$smarty.const._NO}></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-2">
            <label for="view_group"><{$smarty.const._MA_TADMEETIN_CAN_ACCESS_GROUPS}></label>
            <{$enable_group|default:''}>
        </div>

        <div class="col-sm-2">
            <label for="create_group"><{$smarty.const._MA_TADMEETIN_CAN_CREATE_GROUPS}></label>
            <{$enable_create_group|default:''}>
        </div>
        <div class="col-sm-2">
            <label for="post_group"><{$smarty.const._MA_TADMEETIN_CAN_POST_GROUPS}></label>
            <{$enable_post_group|default:''}>
        </div>
        <div class="col-sm-2">
            <label for="sort_group"><{$smarty.const._MA_TADMEETIN_CAN_SORT_GROUPS}></label>
            <{$enable_sort_group|default:''}>
        </div>
    </div>

    <div class="text-center">
        <input type='hidden' name="tad_meeting_cate_sn" value="<{$tad_meeting_cate_sn|default:''|escape}>">
        <{$token_form|default:''}>
        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>
</form>
