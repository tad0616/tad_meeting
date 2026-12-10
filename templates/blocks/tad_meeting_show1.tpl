<{if $block|default:false}>
    <ul class="vertical_menu">
        <{foreach from=$block item=data}>
            <li>
                <a href="<{$xoops_url}>/modules/tad_meeting/index.php?tad_meeting_sn=<{$data.tad_meeting_sn|escape:'url'}>"><{$data.tad_meeting_title|escape}></a>
            </li>
        <{/foreach}>
    </ul>
    <div class="text-end"><a href="<{$xoops_url}>/modules/tad_meeting/index.php" class="badge text-bg-primary" style="background-color:#084298;color:#ffffff;min-height:44px;display:inline-flex;align-items:center;padding:0 1rem" aria-label="<{$smarty.const._TAD_MORE}>：<{$smarty.const._MD_TADMEETIN_INDEX}>"><{$smarty.const._TAD_MORE}></a></div>

<{/if}>