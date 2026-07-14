$(function() {
    $(document).on('change', '#region-field', function() {
        let $this = $(this);
        let citySelect = $('select[name="city"]');
        let toElement = $('select[name="'+$this.data('name-field')+'"]');
        toElement.empty().append('<option value="">'+$this.data('empty-text')+'</option>');
        citySelect.empty().append('<option value="">'+$this.data('empty-text')+'</option>');

        $.each(municipalitiesOptions, function(i, e) {
            if($this.val() == e.r) {
                var s = '<option value="'+ e.m +'"';
                if(e.m == mSelected) { s += ' selected="selected" '}
                s += '>'+ e.n +'</option>';

                toElement.append(s);      
            }    
        });

    });

    $(document).on('change', '#municipality-field', function() {
        let $this = $(this);
        let toElement = $('select[name="'+$this.data('name-field')+'"]');
        toElement.empty().append('<option value="">'+$this.data('empty-text')+'</option>');

        $.each(citiesOptions, function(i, e) {
            if($this.val() == e.m) {
                var s = '<option value="'+ e.c +'"';
                if(e.c == cSelected) { s += ' selected="selected" '}
                s += '>'+ e.n +'</option>';

                toElement.append(s);      
            }    
        });

    });

    $('#region-field').trigger('change');
    $('#municipality-field').trigger('change');
});
