$(document).ready(function() {

    // Default photos, used when no photo was uploaded yet
    const defaultImages = {room: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=85',
                            cottage: 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=800&q=85',
                            table: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=85'
                        };

    // Function for messages (alerts)
    function showMessage(box, message, type) {
        $(box).html(`
            <div class="alert alert-${type} alert-dismissible fade show mt-3 mb-0" role="alert">
                ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `);
    }

    // Function for the ID format n accommodation 
    function formatAccommodationID(type, number) {
        let prefix = '';

        if (type === 'room') {
            prefix = 'RM';
        } else if (type === 'cottage') {
            prefix = 'CT';
        } else if (type === 'table') {
            prefix = 'TB';
        }

        return prefix + '-' + String(number).padStart(3, '0');
    }

    // Function that makes one card
    function makeCard(accommodation, formattedID) {
        // Uploaded photo or the default photo
        let picture = defaultImages[accommodation.type];
        if (accommodation.image) {
            picture = '../uploads/' + accommodation.image;
        }

        let statusClass = 'status-unavailable';
        if (accommodation.status === 'available') {
            statusClass = 'status-available';
        }

        const price = Number(accommodation.price).toLocaleString('en-PH', { minimumFractionDigits: 2 });

        return `
            <div class="col-md-6 col-xl-4">
                <div class="unit-card">
                    <img src="${picture}" class="unit-img" alt="${accommodation.name}">

                    <div class="unit-body">
                        <span class="unit-id"> ${formattedID} </span>
                        <h5 class="unit-name"> ${accommodation.name} </h5>

                        ${accommodation.description ? `<p class="text-muted small"> ${accommodation.description} </p>` : ''}
                        <p class="unit-price"> ₱${price} <small>${accommodation.type === 'table' ? '/ 24 hours' : '/ night'}</small> </p>
                        <span class="${statusClass}"> ${accommodation.status} </span>

                        <div class="mt-3">
                            <button class="action-btn btn-edit" data-id="${accommodation.id}"> 
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button class="action-btn btn-delete" data-id="${accommodation.id}"> 
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>`;
    }

    // Function to retrieve rooms, tables, and cottages
    function retrieveData() {
        $.ajax({
            url: `../admin_actions/accommodations.php?action=read_all`,
            type: 'GET',
            dataType: 'json',

            success: function(res) {
                let roomCards = ''; // handles rooms
                let tableCards = ''; // handles tables
                let cottageCards = ''; // handles cottages

                // Counts (for id display)
                let roomCount = 0;
                let tableCount = 0;
                let cottageCount = 0;

                if (res.status && res.data.length > 0) {
                    res.data.forEach((accommodation) => {

                        if (accommodation.type === 'room') {
                            roomCount++;
                            roomCards += makeCard(accommodation, formatAccommodationID('room', roomCount));

                        } else if (accommodation.type === 'table') {
                            tableCount++;
                            tableCards += makeCard(accommodation, formatAccommodationID('table', tableCount));

                        } else if (accommodation.type === 'cottage') {
                            cottageCount++;
                            cottageCards += makeCard(accommodation, formatAccommodationID('cottage', cottageCount));
                        }
                    });
                } 

                // Message when there is nothing yet
                const empty = '<div class="col-12 text-center py-4"> Nothing here yet. Click "Add Unit" to add one. </div>';

                $("#roomCards").html(roomCards || empty);
                $("#tableCards").html(tableCards || empty);
                $("#cottageCards").html(cottageCards || empty);
            }
        });
    }

    // For the Modal
    const openAccModal = $('#openAccModal');
    const addAccModal = new bootstrap.Modal(document.getElementById('addAccModal'));

    openAccModal.click(function() {
        $("#addAccForm")[0].reset();
        $("#accommodationId").val('');
        $("#imagePreview").hide();
        $("#modalTitle").text("Add New Unit");
        addAccModal.show();
    });

    // Shows a preview of the picture that was chosen
    $("#accommodationImage").change(function() {
        const file = this.files[0];

        if (file) {
            $("#imagePreview").attr('src', URL.createObjectURL(file)).show();
        } else {
            $("#imagePreview").hide();
        }
    });


    // Create new room / table / cottage
    $("#addAccForm").submit(function(e) {
        e.preventDefault();

        const id = $("#accommodationId").val();
        const action = id ? 'update_accommodation' : 'create_accommodation';

        // FormData is needed because the form has a picture
        const formData = new FormData(this);

        $.ajax({
            url: `../admin_actions/accommodations.php?action=${action}`,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res){
                if (res.status === 'success') {
                    showMessage('#accommodationAlertBox', res.msg, 'success');
                    addAccModal.hide();
                    retrieveData();

                } else {
                    showMessage('#accommodationAlertBox', res.msg, 'danger');
                    addAccModal.hide();
                }
            },
            error: function() {
                showMessage('#accommodationAlertBox', 'Something went wrong. The picture may be too big.', 'danger');
                addAccModal.hide();
            }
        });
    });

    // Delete room / table / cottage
    $(document).on('click', '.btn-delete', function() {
        if (confirm('Are you sure you want to delete this accommodation?')) {
            const id = $(this).data('id');

            $.ajax({
                url: '../admin_actions/accommodations.php?action=delete_accommodation',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        showMessage('#accommodationAlertBox', res.msg, 'success');
                        retrieveData();

                    } else {
                        showMessage('#accommodationAlertBox', res.msg, 'danger');                    
                    }
                }
            });
        }
    });

    // Update room / table / cottage
    $(document).on('click', '.btn-edit', function() {
        const id = $(this).data('id');

        $.ajax({
            url: `../admin_actions/accommodations.php?action=read_one&id=${id}`,
            type: 'GET',
            dataType: 'json',

            success: function(res) {
                if (res.status === 'success') {
                    $("#addAccForm")[0].reset();
                    $("#accommodationId").val(res.data.id);
                    $("#accommodationType").val(res.data.type);
                    $("#accommodationName").val(res.data.name);
                    $("#accommodationDescription").val(res.data.description);
                    $("#accommodationPrice").val(res.data.price);
                    $("#accommodationStatus").val(res.data.status);

                    // Show the current photo (if there is one)
                    if (res.data.image) {
                        $("#imagePreview").attr('src', '../uploads/' + res.data.image).show();
                    } else {
                        $("#imagePreview").hide();
                    }

                    $("#modalTitle").text("Edit Unit");
                    addAccModal.show();
                }
            }
        });
    })

    // Calls the function to refresh the cards when the page loads 
    retrieveData();
    });
