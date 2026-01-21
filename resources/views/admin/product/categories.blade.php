@if(isset($category_list) && count($category_list) > 0)

    @foreach($category_list as $parent_cat_id => $parent_cat_name)

        {{-- Skip certain categories if needed --}}
        @if(in_array(strtolower(str_replace(' ', '', $parent_cat_name)), ['dinein', 'pickup']))
            @continue
        @endif

        {{-- Check if parent has subcategories --}}
        @if(isset($sub_category_list[$parent_cat_id]) && !empty($sub_category_list[$parent_cat_id]))

            {{-- Add parent as a selectable option --}}
            <option value="{{ $parent_cat_id }}" {{ in_array($parent_cat_id, $category_ids) ? 'selected' : '' }}>
                {{ $parent_cat_name }}
            </option>

            <optgroup label="{{ $parent_cat_name }}">
                @foreach($sub_category_list[$parent_cat_id] as $sub_cat_id => $sub_cat_name)

                    {{-- Check if this subcategory also has children --}}
                    @if(isset($sub_category_list[$sub_cat_id]) && !empty($sub_category_list[$sub_cat_id]))
                        <optgroup label="-- {{ $sub_cat_name }}">
                            @foreach($sub_category_list[$sub_cat_id] as $sub_cat_id2 => $sub_cat_name2)
                                <option value="{{ $sub_cat_id2 }}" {{ in_array($sub_cat_id2, $category_ids) ? 'selected' : '' }}>
                                    ---- {{ $sub_cat_name2 }}
                                </option>
                            @endforeach
                        </optgroup>
                    @else
                        <option value="{{ $sub_cat_id }}" {{ in_array($sub_cat_id, $category_ids) ? 'selected' : '' }}>
                            -- {{ $sub_cat_name }}
                        </option>
                    @endif

                @endforeach
            </optgroup>

        @else
            {{-- If no subcategories, just add the parent category as an option --}}
            <option value="{{ $parent_cat_id }}" {{ in_array($parent_cat_id, $category_ids) ? 'selected' : '' }}>
                {{ $parent_cat_name }}
            </option>
        @endif

    @endforeach

@endif
