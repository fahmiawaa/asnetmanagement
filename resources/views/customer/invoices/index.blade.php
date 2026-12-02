<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-slate-900">
            {{ __('Invoice Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                <div class="p-6 text-slate-900">
                    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-slate-500">Tagihan untuk {{ $customer->name }}</p>
                            <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Daftar invoice</h3>
                        </div>
                        <a href="{{ route('customer.payments.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#026FAF] px-4 text-center text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#035C91]">
                            Bayar Invoice
                        </a>
                    </div>

                    @if ($invoices->isEmpty())
                        <div class="rounded-xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-500">
                            Belum ada invoice untuk akun Anda.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[640px] border-collapse text-left">
                                <thead class="bg-slate-100/80">
                                    <tr>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Nomor</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jatuh tempo</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                        <th scope="col" class="whitespace-nowrap px-4 py-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($invoices as $invoice)
                                        <tr class="transition-colors duration-150 hover:bg-slate-50">
                                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-900">
                                                <a href="{{ route('customer.invoices.show', $invoice) }}" class="text-[#026FAF] hover:underline">
                                                    {{ $invoice->invoice_number }}
                                                </a>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5 font-mono text-xs tabular-nums text-slate-600">{{ optional($invoice->due_date)->format('d-m-Y') ?? '-' }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-slate-900">Rp {{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</td>
                                            <td class="whitespace-nowrap px-4 py-2.5">
                                                <span class="inline-flex items-center rounded-lg px-2 py-0.5 text-[10px] font-semibold {{ $invoice->status === 'paid' ? 'bg-emerald-600 text-white' : ($invoice->status === 'overdue' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">{{ ucfirst($invoice->status) }}</span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-2.5">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <a href="{{ route('customer.invoices.show', $invoice) }}" class="inline-flex min-h-[44px] items-center text-xs font-medium text-[#026FAF] hover:underline">
                                                        Detail
                                                    </a>
                                                    @if (in_array($invoice->status, ['unpaid', 'overdue'], true))
                                                        <a href="{{ route('customer.payments.create', ['invoice_id' => $invoice->id]) }}" class="inline-flex min-h-[44px] items-center text-xs font-medium text-emerald-700 hover:underline">
                                                            Bayar
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $invoices->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>