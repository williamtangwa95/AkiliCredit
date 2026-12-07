@props([
    'name',
    'label',
    'hint' => 'PDF pekee • Ukubwa usiozidi 5MB',
    'required' => false,
    'existingUrl' => null,
])

<div
    x-data="{
        dragging: false,
        fileName: '',
        fileSize: '',
        errorMsg: '',
        formatSize(bytes) {
            if (!bytes) return '';
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(2) + ' MB';
        },
        setFile(file) {
            this.errorMsg = '';
            if (!file) {
                this.fileName = '';
                this.fileSize = '';
                return;
            }
            const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
            if (!isPdf) {
                this.errorMsg = 'Tafadhali chagua faili la PDF pekee.';
                this.$refs.input.value = '';
                this.fileName = '';
                this.fileSize = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.errorMsg = 'Faili lisizidi ukubwa wa 5MB.';
                this.$refs.input.value = '';
                this.fileName = '';
                this.fileSize = '';
                return;
            }
            this.fileName = file.name;
            this.fileSize = this.formatSize(file.size);
        },
        handleDrop(e) {
            this.dragging = false;
            const files = e.dataTransfer?.files;
            if (!files || !files.length) return;
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            this.$refs.input.files = dt.files;
            this.setFile(files[0]);
        },
        clearFile() {
            this.$refs.input.value = '';
            this.fileName = '';
            this.fileSize = '';
            this.errorMsg = '';
        }
    }"
    class="flex flex-col"
>
    <div class="flex items-center justify-between gap-2 mb-2">
        <label class="text-xs font-bold text-slate-700 leading-snug">
            {{ $label }} @if($required)<span class="text-rose-500">*</span>@endif
        </label>
        @if($existingUrl)
            <a href="{{ $existingUrl }}" target="_blank"
               class="inline-flex items-center gap-1 text-[11px] font-bold text-[rgb(0,102,254)] hover:underline shrink-0">
                <i data-lucide="external-link" class="w-3 h-3"></i>
                <span>Angalia Iliyopo</span>
            </a>
        @endif
    </div>

    <div
        @click="$refs.input.click()"
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="handleDrop($event)"
        :class="{
            'border-[rgb(0,102,254)] bg-blue-50/70 ring-4 ring-blue-500/10': dragging,
            'border-emerald-300 bg-emerald-50/40 hover:border-emerald-400': fileName && !dragging,
            'border-slate-200 bg-slate-50/70 hover:border-[rgb(0,102,254)] hover:bg-blue-50/30': !fileName && !dragging
        }"
        class="relative group rounded-2xl border-2 border-dashed p-4 transition-all duration-200 cursor-pointer flex flex-col justify-between min-h-[126px]"
    >
        <input
            x-ref="input"
            type="file"
            name="{{ $name }}"
            accept="application/pdf,.pdf"
            @if($required) required @endif
            @change="setFile($event.target.files[0])"
            class="sr-only"
        >

        <!-- Empty State -->
        <div x-show="!fileName" class="flex flex-col items-center justify-center text-center my-auto py-1 space-y-2">
            <div class="h-10 w-10 rounded-xl bg-white border border-slate-200/80 shadow-xs flex items-center justify-center text-[rgb(0,102,254)] group-hover:scale-105 group-hover:border-blue-200 transition-transform">
                <i data-lucide="file-up" class="w-5 h-5"></i>
            </div>
            <div class="space-y-0.5">
                <p class="text-xs font-bold text-slate-700 group-hover:text-[rgb(0,102,254)] transition-colors">
                    Bofya au buruta PDF hapa
                </p>
                <p class="text-[11px] text-slate-400 font-medium">{{ $hint }}</p>
            </div>
        </div>

        <!-- Selected File State -->
        <div x-show="fileName" x-cloak class="flex flex-col justify-between h-full space-y-3 my-auto">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-center text-rose-600 shrink-0 shadow-xs">
                    <span class="text-[10px] font-black tracking-tight">PDF</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-slate-900 truncate" x-text="fileName" :title="fileName"></p>
                    <div class="mt-1 flex items-center gap-2">
                        <span class="text-[11px] font-semibold text-slate-500" x-text="fileSize"></span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                            <i data-lucide="check" class="w-2.5 h-2.5"></i> Tayari
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-between pt-2 border-t border-emerald-200/60">
                <span class="text-[10px] font-semibold text-slate-500">Bofya kubadilisha faili</span>
                <button
                    type="button"
                    @click.stop="clearFile()"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-200 text-[11px] font-bold transition-colors"
                >
                    <i data-lucide="x" class="w-3 h-3"></i>
                    <span>Ondoa</span>
                </button>
            </div>
        </div>
    </div>

    <p x-show="errorMsg" x-cloak x-text="errorMsg" class="mt-1.5 text-[11px] font-bold text-rose-600"></p>
    @error($name)
        <p class="mt-1.5 text-[11px] font-bold text-rose-600">{{ $message }}</p>
    @enderror
</div>
