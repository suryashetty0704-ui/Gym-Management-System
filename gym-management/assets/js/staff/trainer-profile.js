document.addEventListener("DOMContentLoaded", () => {

    const modal = document.getElementById('trainerProfileModal');
    const openBtn = document.getElementById('openTrainerProfileBtn');
    const closeBtn = document.getElementById('tmCancelBtn');
    const loading = document.getElementById('tmLoading');
    const content = document.getElementById('tmContent');
    const dropdown = document.getElementById('userDropdown');

    // OPEN MODAL
    openBtn?.addEventListener('click', () => {

        if (!modal) {
            console.error("Modal not found");
            return;
        }

        // dropdown close
        dropdown?.classList.add('hidden');

        modal.classList.remove('hidden');
        loading?.classList.remove('hidden');
        content?.classList.add('hidden');

        fetchProfile();
    });

    // CLOSE
    closeBtn?.addEventListener('click', () => {
        modal?.classList.add('hidden');
    });

    function fetchProfile() {
        fetch(BASE_URL + "trainer/get-trainer-profile.php")
            .then(res => res.json())
            .then(data => {

                loading?.classList.add('hidden');
                content?.classList.remove('hidden');

                if (!data.success) return;

                const t = data.trainer;

                document.getElementById('tm_staff_name').value = t.staff_name || '';
                document.getElementById('tm_email').value = t.email || '';
                document.getElementById('tm_phone').value = t.phone || '';

                // IMAGE SET
                if (t.profile_image) {
                    let img = document.getElementById('tmAvatarImg');

                    if (!img) {
                        img = document.createElement('img');
                        img.id = 'tmAvatarImg';
                        img.className = 'w-full h-full object-cover';
                        document.getElementById('tmAvatarBtn').appendChild(img);
                    }

                    img.src = BASE_URL + "assets/uploads/trainers/" + t.profile_image;
                }
            });
    }

});