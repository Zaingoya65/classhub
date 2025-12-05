 <label class="fw-bold small-text mb-1">{{ $label }} <span class="text-danger">*</span></label>
            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fa-solid {{ $icon }}"></i>
                </span>
                <input type="{{ $type }}" name="{{ $name }}" class="form-control" placeholder="{{ $placeholder }}" required>  
            </div>
            @error($name)
                    <span class="text-danger">{{ $message }}</span>
            @enderror