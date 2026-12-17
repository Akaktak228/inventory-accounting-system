import './slider-script.js'
document.addEventListener('DOMContentLoaded', () => {

    const departmentSelect = document.querySelector('#department_id');
    const roomSelect = document.querySelector('#room_id');

    if (departmentSelect && roomSelect) {
        const filterRooms = () => {
            const departmentId = departmentSelect.value;

            Array.from(roomSelect.options).forEach((option, index) => {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }

                const optionDepartmentId = option.dataset.departmentId;

                option.hidden =
                    departmentId !== '' &&
                    optionDepartmentId !== departmentId;
            });

            const selectedOption = roomSelect.selectedOptions[0];

            if (selectedOption && selectedOption.hidden) {
                roomSelect.value = '';
            }
        };

        departmentSelect.addEventListener('change', filterRooms);

        filterRooms();
    }

    document.querySelectorAll('[data-inspection-form]').forEach((form) => {
        const presenceSelect = form.querySelector('[data-presence-select]');
        const roomSelect = form.querySelector('[data-actual-room-select]');

        if (!presenceSelect || !roomSelect) {
            return;
        }

        const updateRoomField = () => {
            const isPresent = presenceSelect.value === 'present';

            roomSelect.disabled = !isPresent;
            roomSelect.required = isPresent;

            if (!isPresent) {
                roomSelect.value = '';
            }
        };

        presenceSelect.addEventListener('change', updateRoomField);

        updateRoomField();
    });
});



