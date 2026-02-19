import './bootstrap';



    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btn-delete');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault(); // Detiene el envío automático

                const form = this.closest('.form-delete');

                Swal.fire({
                    title: '¿ESTÁS SEGURO?',
                    text: "Esta acción no se puede deshacer y eliminará el archivo local.",
                    icon: 'warning',
                    showCancelButton: true,
                    background: '#1e293b', // bg-slate-800
                    color: '#f8fafc',      // text-slate-50
                    confirmButtonColor: '#ef4444', // red-500
                    cancelButtonColor: '#475569',  // slate-600
                    confirmButtonText: 'SÍ, ELIMINAR',
                    cancelButtonText: 'CANCELAR',
                    customClass: {
                        popup: 'rounded-[2rem] border border-slate-700 shadow-2xl',
                        title: 'font-black italic tracking-tighter',
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Envía el formulario si confirmó
                    }
                });
            });
        });
    });

