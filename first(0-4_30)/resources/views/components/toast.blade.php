<div>
@if ($msg=='success')
 <h2 class="text-green-500 text-lg w-50 p-4 rounded-l-lg bg-green-200">Success</h2>
@elseif($msg=='warning')
<h2 class="text-yellow-500 text-lg  w-50 p-4 rounded-l-lg bg-yellow-200">Warning</h2>
@elseif($msg=='warning')
<h2 class="text-red-500 text-lg p-4  w-50 rounded-l-lg bg-red-200">Error</h2>

@endif
   
</div>