/**
 * SweetAlert2 Helper Class
 * Provides easy-to-use methods for common alert and confirmation dialogs
 */
class SweetAlertHelper {
    /**
     * Show a success message
     * @param {string} title - The title of the alert
     * @param {string} message - The message to display
     * @param {string} [confirmButtonText='OK'] - Text for the confirm button
     * @returns {Promise} A promise that resolves when the alert is closed
     */
    static success(title, message, confirmButtonText = 'OK') {
        return Swal.fire({
            title: title,
            text: message,
            icon: 'success',
            confirmButtonText: confirmButtonText,
            customClass: {
                confirmButton: 'swal2-confirm'
            }
        });
    }

    /**
     * Show an error message
     * @param {string} title - The title of the alert
     * @param {string} message - The message to display
     * @param {string} [confirmButtonText='OK'] - Text for the confirm button
     * @returns {Promise} A promise that resolves when the alert is closed
     */
    static error(title, message, confirmButtonText = 'OK') {
        return Swal.fire({
            title: title,
            text: message,
            icon: 'error',
            confirmButtonText: confirmButtonText,
            customClass: {
                confirmButton: 'swal2-confirm'
            }
        });
    }

    /**
     * Show a warning message
     * @param {string} title - The title of the alert
     * @param {string} message - The message to display
     * @param {string} [confirmButtonText='OK'] - Text for the confirm button
     * @returns {Promise} A promise that resolves when the alert is closed
     */
    static warning(title, message, confirmButtonText = 'OK') {
        return Swal.fire({
            title: title,
            text: message,
            icon: 'warning',
            confirmButtonText: confirmButtonText,
            customClass: {
                confirmButton: 'swal2-confirm'
            }
        });
    }

    /**
     * Show an info message
     * @param {string} title - The title of the alert
     * @param {string} message - The message to display
     * @param {string} [confirmButtonText='OK'] - Text for the confirm button
     * @returns {Promise} A promise that resolves when the alert is closed
     */
    static info(title, message, confirmButtonText = 'OK') {
        return Swal.fire({
            title: title,
            text: message,
            icon: 'info',
            confirmButtonText: confirmButtonText,
            customClass: {
                confirmButton: 'swal2-confirm',
                icon: 'animate__animated animate__pulse'
            },
            // showClass: {
            //     popup: 'animate__animated animate__fadeInDown',
            //     icon: 'animate__animated animate__pulse'
            // }
        });
    }

    /**
     * Show a confirmation dialog
     * @param {string} title - The title of the confirmation dialog
     * @param {string} text - The message to display
     * @param {string} [confirmButtonText='Sí, confirmar'] - Text for the confirm button
     * @param {string} [cancelButtonText='Cancelar'] - Text for the cancel button
     * @returns {Promise<boolean>} A promise that resolves to true if confirmed, false if cancelled
     */
    static async confirm(title, text, confirmButtonText = 'Sí, confirmar', cancelButtonText = 'Cancelar') {
        const result = await Swal.fire({
            title: title,
            text: text,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: confirmButtonText,
            cancelButtonText: cancelButtonText,
            customClass: {
                // popup: 'animate__animated animate__fadeInDown',
                icon: 'animate__animated animate__pulse'
            },
            buttonsStyling: true,
            reverseButtons: false,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            // showClass: {
            //     popup: 'animate__animated animate__fadeInDown',
            //     icon: 'animate__animated animate__pulse'
            // },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            },
            focusConfirm: false,
            showCloseButton: true
        });
        return result.isConfirmed;
    }

    /**
     * Show a toast notification
     * @param {string} title - The title of the toast
     * @param {string} [icon='success'] - The icon to show (success, error, warning, info, question)
     * @param {number} [timer=3000] - Time in milliseconds before the toast auto-closes
     * @param {string} [position='top-end'] - Position of the toast
     */
    static toast(title, icon = 'success', timer = 3000, position = 'top-end') {
        const Toast = Swal.mixin({
            toast: true,
            position: position,
            showConfirmButton: false,
            timer: timer,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        Toast.fire({
            icon: icon,
            title: title
        });
    }
}

// Example usage:
/*
// Success message
SweetAlertHelper.success('Éxito', 'La operación se completó correctamente');

// Error message
SweetAlertHelper.error('Error', 'Ocurrió un error inesperado');

// Confirmation dialog
const confirmed = await SweetAlertHelper.confirm(
    'Eliminar registro',
    '¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.'
);
if (confirmed) {
    // Proceed with deletion
}

// Toast notification
SweetAlertHelper.toast('Cambios guardados correctamente', 'success');
*/