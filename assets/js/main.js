$(document).ready(function(){
    let expIndex = 1;
    $('.btn-add-experiencia').click(function(){
        let html = `<div class="input-group mb-2 experiencia-group">
            <input type="text" class="form-control" name="experiencias[${expIndex}][cargo]" placeholder="Cargo">
            <input type="text" class="form-control" name="experiencias[${expIndex}][empresa]" placeholder="Empresa">
            <input type="text" class="form-control" name="experiencias[${expIndex}][periodo]" placeholder="Período">
            <input type="text" class="form-control" name="experiencias[${expIndex}][descricao]" placeholder="Descrição">
            <button type="button" class="btn btn-danger btn-remove">-</button>
        </div>`;
        $('#experiencias-container').append(html);
        expIndex++;
    });

    let refIndex = 1;
    $('.btn-add-referencia').click(function(){
        let html = `<div class="input-group mb-2 referencia-group">
            <input type="text" class="form-control" name="referencias[${refIndex}][nome]" placeholder="Nome da referência">
            <input type="text" class="form-control" name="referencias[${refIndex}][contato]" placeholder="Contato">
            <button type="button" class="btn btn-danger btn-remove">-</button>
        </div>`;
        $('#referencias-container').append(html);
        refIndex++;
    });

    $(document).on('click', '.btn-remove', function(){
        $(this).closest('.input-group').remove();
    });
});