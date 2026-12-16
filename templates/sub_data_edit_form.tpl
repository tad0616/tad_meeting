<script type="text/javascript">
    $(document).ready(function(){
        var data_unit = '';
        var data_job = '';

        //依處室與職務自動產生報告標題
        function tadMeetingAutoDataTitle() {
            data_unit = $("#tad_meeting_data_unit option:selected").text();
            if ($("#tad_meeting_data_job option:selected").text() != "") {
                data_job = '<{$smarty.const._MD_TADMEETIN_BRACKETS_L}>' + $("#tad_meeting_data_job option:selected").text() + '<{$smarty.const._MD_TADMEETIN_BRACKETS_R}>';
            }
            $('#tad_meeting_data_title').val(data_unit + data_job + '<{$smarty.const._MD_TADMEETIN_REPORT}>');
        }
        $("#tad_meeting_data_unit").blur(tadMeetingAutoDataTitle);
        $("#tad_meeting_data_job").on('change', tadMeetingAutoDataTitle);

        //展開／收合報告表單
        $('#data_edit_form').on('click', function(){
            var form = $('#myForm');
            form.toggle();
            $(this).attr('aria-expanded', form.is(':visible') ? 'true' : 'false');
            if (form.is(':visible')) {
                $('#tad_meeting_data_unit').trigger('focus');
            }
        });
    });
</script>

<{if $post_meeting|default:false}>
    <div id="tad_meeting_data_form" class="tm-report-toggle">
        <button type="button" id="data_edit_form" class="btn btn-success" aria-controls="myForm" aria-expanded="<{if $tad_meeting_data_sn|default:false}>true<{else}>false<{/if}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_REPORT}></button>
    </div>

    <form action="<{$action|default:''}>" method="post" id="myForm" enctype="multipart/form-data" class="tm-form-panel" <{if !$tad_meeting_data_sn|default:false}>style="display: none;"<{/if}>>
        <h2 class="tm-form-title">
            <{if $tad_meeting_data_sn|default:false}>
                <i class="fa fa-pen-to-square" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>：<{$tad_meeting_data_title|default:''|escape}>
            <{else}>
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TADMEETIN_ADD_REPORT}>
            <{/if}>
        </h2>

        <div class="row g-3">
            <!--處室-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_data_unit"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_UNIT}></label>
                <select name="tad_meeting_data_unit" id="tad_meeting_data_unit" class="form-select">
                    <option value="" <{if $tad_meeting_data_unit ==""}>selected="selected"<{/if}>></option>
                    <{foreach from=$meeting_unit item=unit}>
                        <option value="<{$unit|default:''|escape}>" <{if $tad_meeting_data_unit == $unit}>selected="selected"<{/if}>><{$unit|default:''|escape}></option>
                    <{/foreach}>
                </select>
            </div>

            <!--職務-->
            <div class="col-md-6">
                <label class="form-label" for="tad_meeting_data_job"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_JOB}></label>
                <select name="tad_meeting_data_job" id="tad_meeting_data_job" class="form-select">
                    <option value="" <{if $tad_meeting_data_job ==""}>selected="selected"<{/if}>></option>
                    <{foreach from=$meeting_job item=job}>
                        <option value="<{$job|default:''|escape}>" <{if $tad_meeting_data_job == $job}>selected="selected"<{/if}>><{$job|default:''|escape}></option>
                    <{/foreach}>
                </select>
            </div>

            <!--報告標題-->
            <div class="col-12">
                <label class="form-label" for="tad_meeting_data_title"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_TITLE}></label>
                <input type="text" name="tad_meeting_data_title" id="tad_meeting_data_title" class="form-control" value="<{$tad_meeting_data_title|default:''|escape}>" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_TITLE}>">
            </div>

            <!--報告內容-->
            <div class="col-12">
                <label class="form-label" for="tad_meeting_data_content"><{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_CONTENT}></label>
                <textarea name="tad_meeting_data_content" rows="8" id="tad_meeting_data_content" class="form-control" placeholder="<{$smarty.const._MD_TADMEETIN_TAD_MEETING_DATA_CONTENT}>" aria-describedby="tad_meeting_data_content_hint"><{$tad_meeting_data_content|default:''|escape}></textarea>
                <div id="tad_meeting_data_content_hint" class="tm-form-hint"><{$smarty.const._MD_TADMEETIN_CONTENT_HINT}></div>
            </div>

            <!--上傳-->
            <div class="col-12">
                <div class="form-label"><{$smarty.const._MD_TADMEETIN_UP_TAD_MEETING_DATA_SN}></div>
                <{$up_tad_meeting_data_sn_form|default:''}>
            </div>
        </div>

        <div class="tm-form-actions">
            <input type="hidden" name="tad_meeting_data_sort" id="tad_meeting_data_sort_value" value="<{$tad_meeting_data_sort|default:''|escape}>">
            <input type="hidden" name="tad_meeting_sn" value="<{$tad_meeting_sn|default:''|escape}>">
            <input type="hidden" name="tad_meeting_data_sn" value="<{$tad_meeting_data_sn|default:''|escape}>">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="<{$next_op|default:''}>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}></button>
        </div>
    </form>
<{/if}>
