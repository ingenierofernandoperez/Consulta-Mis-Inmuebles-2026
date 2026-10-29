<div class="row">
    <div class="col s12 m12 l12">
        <a href="{{ route('backoffice.faq.show', $id) }}" class="btn-floating btn-small waves-effect waves-light mt-1 pl-1 mb-1" style="background:#555 !important;"><i class="material-icons">remove_red_eye</i></a>
        <a href="{{ route('backoffice.faq.edit', $id) }}" class="btn-floating btn-small waves-effect waves-light mt-1 pl-1 mb-1 green"><i class="material-icons">edit</i></a>
        <a href="#" class="btn-floating btn-small waves-effect waves-light mt-1 pl-1 mb-1 red" onclick="eliminarFaq('{{ $id }}', '{{ $question }}')"><i class="material-icons">delete</i></a>
    </div>
</div>
