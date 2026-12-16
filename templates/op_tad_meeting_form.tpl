<script type="text/javascript">
    $(document).ready(function(){
        //依開會日期與會議類別自動產生會議名稱
        function tadMeetingAutoTitle() {
            var meeting_time = $("#tad_meeting_datetime").val().substr(0, 10);
            var meeting_type = $("#tad_meeting_cate option:selected").text();
            $('#tad_meeting_title').val(meeting_time + ' ' + meeting_type);
        }
        $("#tad_meeting_datetime").blur(tadMeetingAutoTitle);
        $("#tad_meeting_cate").on('change', tadMeetingAutoTitle);
    });
</script>

<{if $create_meeting|default:false}>
    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" class="tm-form-panel">
        <h2 class="tm-form-title">
            <{if $tad_meeting_sn|default:false}>
                <i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>：<{$tad_meeting_title|default:''|escape}>
            <{else}>
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_MEETING}>
            <{/if}>
        </h2>

        <div class="row g-3">
            <!--開會日期 datetime-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_datetime"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATETIME}></label>
                <input type="text" name="tad_meeting_datetime" id="tad_meeting_datetime" class="form-control validate[required]" value="<{$tad_meeting_datetime|default:''|escape}>" onfocus="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm', startDate:'%y-%M-%d %H:%m'})" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm', startDate:'%y-%M-%d %H:%m'})" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATETIME}>" autocomplete="off">
            </div>

            <!--會議類別-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_cate"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_CATE_SN}></label>
                <select name="tad_meeting_cate_sn" id="tad_meeting_cate" class="form-select validate[required]">
                    <option value=""></option>
                    <{foreach from=$tad_meeting_cate_sn_options item=opt}>
                        <option value="<{$opt.tad_meeting_cate_sn|escape}>" <{if $tad_meeting_cate_sn==$opt.tad_meeting_cate_sn}>selected<{/if}>><{$opt.tad_meeting_cate_title|escape}></option>
                    <{/foreach}>
                </select>
            </div>

            <!--會議名稱-->
            <div class="col-12">
                <label class="form-label" for="tad_meeting_title"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_TITLE}></label>
                <input type="text" name="tad_meeting_title" id="tad_meeting_title" class="form-control validate[required]" value="<{$tad_meeting_title|default:''|escape}>" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_TITLE}>">
            </div>

            <!--會議地點-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_place"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_PLACE}></label>
                <select name="tad_meeting_place" id="tad_meeting_place" class="form-select validate[required]">
                    <{foreach from=$meeting_place item=place}>
                        <option value="<{$place|default:''|escape}>" <{if $tad_meeting_place == $place}>selected="selected"<{/if}>><{$place|default:''|escape}></option>
                    <{/foreach}>
                </select>
            </div>

            <!--會議主席-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_chairman"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_CHAIRMAN}></label>
                <input type="text" name="tad_meeting_chairman" id="tad_meeting_chairman" class="form-control" value="<{$tad_meeting_chairman|default:''|escape}>" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_CHAIRMAN}>">
            </div>

            <!--相關補充說明-->
            <div class="col-12">
                <label class="form-label" for="tad_meeting_note"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_NOTE}></label>
                <textarea name="tad_meeting_note" rows="6" id="tad_meeting_note" class="form-control" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_NOTE}>"><{$tad_meeting_note|default:''|escape}></textarea>
            </div>
        </div>

        <div class="tm-form-actions">
            <input type="hidden" name="tad_meeting_sn" value="<{$tad_meeting_sn|default:''|escape}>">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="<{$next_op|default:''}>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
        </div>
    </form>
<{/if}>
