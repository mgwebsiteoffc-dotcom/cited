@if($isLive)
    <div class="rounded-2xl bg-emerald-50 border-2 border-emerald-300 p-4 mb-4">
        <div class="flex items-start gap-3">
            <div class="h-9 w-9 rounded-xl bg-emerald-500 grid place-items-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <h3 class="font-semibold text-emerald-900 text-sm">Live delivery is ON</h3>
                <p class="text-xs text-emerald-800 mt-1 leading-relaxed">
                    Emails and WhatsApp messages are being sent to real customers. Every send is recorded in the delivery log.
                </p>
            </div>
        </div>
    </div>
@else
    <div class="rounded-2xl bg-amber-50 border-2 border-amber-300 p-4 mb-4">
        <div class="flex items-start gap-3">
            <div class="h-9 w-9 rounded-xl bg-amber-500 grid place-items-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-semibold text-amber-900 text-sm">Development mode — nothing is actually sent</h3>
                <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                    {{ $simulationReason }}
                </p>
                <p class="text-xs text-amber-800 mt-1.5 leading-relaxed">
                    Messages are still fully rendered and written to the
                    <a href="{{ route('admin.notifications.logs') }}" class="underline font-medium">delivery log</a>
                    so you can review exactly what a customer would receive. No email or WhatsApp will reach a real
                    contact until <code class="bg-amber-100 px-1 rounded">APP_ENV=production</code> and delivery mode is Live.
                </p>
            </div>
        </div>
    </div>
@endif
