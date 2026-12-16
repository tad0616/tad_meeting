<{if $block|default:false}>
    <div class="mod-tad-meeting-block">
        <ul class="tm-block-list">
            <{foreach from=$block item=data}>
                <li>
                    <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$data.tad_meeting_sn|escape:'url'}>" title="<{$data.tad_meeting_title|escape}>">
                        <span class="tm-block-date"><{$data.date|default:''|escape}></span>
                        <span class="tm-block-title"><{$data.tad_meeting_title|escape}></span>
                    </a>
                </li>
            <{/foreach}>
        </ul>
        <div class="tm-block-more">
            <a href="<{$xoops_url}>/modules/tad_meeting/index.php" aria-label="<{$smarty.const._MB_TAD_MEETING_MORE_DESC}>"><{$smarty.const._MB_TAD_MEETING_MORE}> <i class="fa fa-angle-right" aria-hidden="true"></i></a>
        </div>
    </div>
<{/if}>
