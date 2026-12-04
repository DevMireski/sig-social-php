/* Tabelas do painel: DataTables (busca, ordenação e paginação) ocupando a altura que sobra da tela. */
(function ($) {
    'use strict';

    $(function () {
        var $tabela = $('table.tabela-dados');
        if (!$tabela.length) { return; }

        var dt = $tabela.DataTable({
            language: {
                search: 'Buscar:',
                lengthMenu: 'Mostrar _MENU_ por página',
                info: 'Mostrando _START_ a _END_ de _TOTAL_',
                infoEmpty: 'Nenhum registro',
                infoFiltered: '(filtrado de _MAX_)',
                zeroRecords: 'Nada encontrado para essa busca.',
                emptyTable: 'Nenhum registro cadastrado.',
                paginate: { first: '«', previous: '‹', next: '›', last: '»' }
            },
            order: [],                        // mantém a ordem que veio do PHP
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            scrollY: '300px',                 // valor provisório: ajustarAltura() define o real
            scrollCollapse: false,
            // a última coluna (Ações) não ordena nem entra na busca
            columnDefs: [{ targets: -1, orderable: false, searchable: false, className: 'text-end text-nowrap' }]
        });

        // a área de rolagem da tabela ocupa tudo que sobra da tela abaixo dela
        function ajustarAltura() {
            var area  = document.querySelector('.admin-tabela');
            var corpo = area.querySelector('.dt-scroll-body');
            var topo  = area.getBoundingClientRect().top + window.scrollY;
            var usado = area.offsetHeight - corpo.offsetHeight;   // busca, cabeçalho e paginação
            var livre = window.innerHeight - topo - usado - 24;

            corpo.style.height = Math.max(livre, 220) + 'px';
            corpo.style.maxHeight = 'none';
            dt.columns.adjust();
        }

        ajustarAltura();
        window.addEventListener('resize', ajustarAltura);
    });
})(jQuery);
