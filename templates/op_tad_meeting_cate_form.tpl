<form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" class="tm-form-panel">
    <!--基本設定-->
    <section class="tm-form-section" aria-labelledby="tm-cate-basic-title">
        <h2 id="tm-cate-basic-title" class="tm-form-section-title"><{$smarty.const._MA_TADMEETIN_BASIC_SETTING}></h2>
        <div class="row g-3">
            <!--分類標題-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_cate_title"><{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_TITLE}></label>
                <input type="text" name="tad_meeting_cate_title" id="tad_meeting_cate_title" class="form-control validate[required]" value="<{$tad_meeting_cate_title|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_TITLE}>">
            </div>

            <!--父分類-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_cate_parent_sn"><{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_PARENT_SN}></label>
                <select name="tad_meeting_cate_parent_sn" id="tad_meeting_cate_parent_sn" class="form-select">
                    <option value="0" <{if ($tad_meeting_cate_parent_sn|default:0) == 0}>selected<{/if}>><{$smarty.const._MA_TADMEETIN_TOP_CATE}></option>
                    <{foreach from=$parent_cate_options|default:[] item=pcate}>
                        <option value="<{$pcate.tad_meeting_cate_sn|escape}>" <{if ($tad_meeting_cate_parent_sn|default:0) == $pcate.tad_meeting_cate_sn}>selected<{/if}>><{$pcate.tad_meeting_cate_title|escape}></option>
                    <{/foreach}>
                </select>
            </div>

            <!--分類說明-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_cate_desc"><{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_DESC}></label>
                <input type="text" name="tad_meeting_cate_desc" id="tad_meeting_cate_desc" class="form-control" value="<{$tad_meeting_cate_desc|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_DESC}>">
            </div>

            <!--分類排序-->
            <div class="col-6 col-md-3">
                <label class="form-label" for="tad_meeting_cate_sort"><{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_SORT}></label>
                <input type="number" min="0" name="tad_meeting_cate_sort" id="tad_meeting_cate_sort" class="form-control" value="<{$tad_meeting_cate_sort|default:''|escape}>" placeholder="<{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_SORT}>">
            </div>

            <!--狀態-->
            <div class="col-6 col-md-3">
                <fieldset>
                    <legend class="form-label fs-6"><{$smarty.const._MA_TADMEETIN_TAD_MEETING_CATE_ENABLE}></legend>
                    <div class="d-flex align-items-center gap-3" style="min-height: 44px;">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="tad_meeting_cate_enable" id="tad_meeting_cate_enable_1" value="1" <{if $tad_meeting_cate_enable =="1"}>checked<{/if}>>
                            <label class="form-check-label" for="tad_meeting_cate_enable_1"><{$smarty.const._YES}></label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="tad_meeting_cate_enable" id="tad_meeting_cate_enable_0" value="0" <{if $tad_meeting_cate_enable !="1"}>checked<{/if}>>
                            <label class="form-check-label" for="tad_meeting_cate_enable_0"><{$smarty.const._NO}></label>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </section>

    <!--權限設定-->
    <section class="tm-form-section" aria-labelledby="tm-cate-perm-title">
        <h2 id="tm-cate-perm-title" class="tm-form-section-title"><{$smarty.const._MA_TADMEETIN_PERM_SETTING}></h2>
        <p id="tm-cate-perm-hint" class="tm-form-hint mt-0 mb-3"><{$smarty.const._MA_TADMEETIN_MULTI_SELECT_HINT}></p>
        <div class="row g-3 tm-perm-grid">
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="view_group"><{$smarty.const._MA_TADMEETIN_CAN_ACCESS_GROUPS}></label>
                <{$enable_group|default:''}>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="create_group"><{$smarty.const._MA_TADMEETIN_CAN_CREATE_GROUPS}></label>
                <{$enable_create_group|default:''}>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="post_group"><{$smarty.const._MA_TADMEETIN_CAN_POST_GROUPS}></label>
                <{$enable_post_group|default:''}>
            </div>
            <div class="col-sm-6 col-xl-3">
                <label class="form-label" for="sort_group"><{$smarty.const._MA_TADMEETIN_CAN_SORT_GROUPS}></label>
                <{$enable_sort_group|default:''}>
            </div>
        </div>
    </section>

    <div class="tm-form-actions">
        <input type="hidden" name="tad_meeting_cate_sn" value="<{$tad_meeting_cate_sn|default:''|escape}>">
        <{$token_form|default:''}>
        <input type="hidden" name="op" value="<{$next_op|default:''}>">
        <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
    </div>
</form>
