<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">NIS</label>
        <input 
            type="text"
            name="nis"
            value="{{ old('nis', $student->nis ?? '') }}"
            class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none"
            required
        >
        @error('nis')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">Student Name</label>
        <input 
            type="text"
            name="name"
            value="{{ old('name', $student->name ?? '') }}"
            class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none"
            required
        >
        @error('name')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">Class</label>
        <select name="class_level" class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none" required>
            <option value="">Choose Class</option>
            @foreach(['10', '11', '12'] as $level)
                <option value="{{ $level }}" @selected(old('class_level', $student->class_level ?? '') == $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('class_level')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">Major</label>
        <select name="major" class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none" required>
            <option value="">Choose Major</option>
            @foreach(['RPL', 'MP', 'ML', 'PSPT', 'TKJ', 'DKV', 'AKL', 'PH', 'BD'] as $major)
                <option value="{{ $major }}" @selected(old('major', $student->major ?? '') == $major)>
                    {{ $major }}
                </option>
            @endforeach
        </select>
        @error('major')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">Class Number</label>
        <select name="class_number" class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none" required>
            <option value="">Choose Number</option>
            @foreach(['1', '2', '3', '4'] as $number)
                <option value="{{ $number }}" @selected(old('class_number', $student->class_number ?? '') == $number)>
                    {{ $number }}
                </option>
            @endforeach
        </select>
        @error('class_number')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-600 mb-2">RFID UID</label>
        <input 
            type="text"
            name="rfid_uid"
            value="{{ old('rfid_uid', $student->rfid_uid ?? '') }}"
            class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none"
            required
        >
        @error('rfid_uid')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-600 mb-2">Face Reference Photo</label>
    <input 
        type="file" 
        name="photo_front" 
        accept="image/*" 
        class="w-full bg-[#F8F8FC] border border-slate-200 rounded-2xl px-4 py-3 outline-none"
        {{ $student ? '' : 'required' }}
    >

    @if($student && $student->photo_front)
        <img src="{{ asset('storage/' . $student->photo_front) }}"
             class="mt-4 w-40 rounded-2xl border border-slate-200">
    @endif

    @error('photo_front')
        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
    @enderror
</div>