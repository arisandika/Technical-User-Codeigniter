<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{title} | Lyrid App</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{base_url}assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{base_url}assets/css/style.css" rel="stylesheet">
</head>

<body>

    {! content !}

    <script src="{base_url}assets/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {if $success_msg != ''}
    <script>
        var successMessage = "{success_msg}";
        {noparse}
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: successMessage, 
            confirmButtonColor: '#2ca87f' 
        });
        {/noparse}
    </script>
    {endif}

    {if $error_msg != ''}
    <script>
        var errorMessage = "{error_msg}";
        {noparse}
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: errorMessage, 
            confirmButtonColor: '#DC2626' 
        });
        {/noparse}
    </script>
    {endif}

</body>

</html>