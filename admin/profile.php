<?php
require "include/header.php";
$stmt = $mysqli->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_array();

?>
<div class="main-container">
    <div class=" xs-pd-20-10">
        <div class="min-height-200px">
            <div class="page-header">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="title">
                            <h4>Profile</h4>
                        </div>
                        <nav aria-label="breadcrumb" role="navigation">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Profile</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
                    <div class="pd-20 card-box height-100-p">
                        <h5 class="text-center h5 mb-0"><?php echo ucwords($data['full_name']) ?></h5>
                        <p class="text-center text-muted font-14"><?php echo $data['role'] ?></p>
                        <div class="profile-info">
                            <h5 class="mb-20 h5 text-blue">Contact Information</h5>
                            <ul>
                                <li>
                                    <span>Email Address:</span>
                                    <?php echo $data['email'] ?>
                                </li>
                                <li>
                                    <span>About:</span>
                                    <?php echo strtoupper("Business Data") ?>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30">
                    <div class="card-box height-100-p overflow-hidden">
                        <div class="profile-tab height-100-p">
                            <div class="tab height-100-p">
                                <ul class="nav nav-tabs customtab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#timeline" role="tab">Task</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#setting" role="tab">Settings</a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Timeline Tab start -->
                                    
                                    <!-- Timeline Tab End -->
                                    <!-- Tasks Tab start -->
                                    <!-- Setting Tab start -->
                                    <div class="tab-pane fade height-100-p" id="setting" role="tabpanel">
                                        <div class="container-fluid">
                                            <div class="">
                                                <div class="profile-setting">
                                                    <form class="form" method="post" action="update-details.php" id="update-form">
                                                        <h4 class="text-blue h5 mb-20">Edit Your Personal Details</h4>

                                                        <div class="form-group">
                                                            <label for="name">Full Name</label>
                                                            <input class="form-control border-primary" type="text" id="name" name="name" placeholder="Enter your full name" value="<?php echo $data['full_name'] ?>">
                                                            <div class="error" id="name-error"></div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="email">Email Address</label>
                                                            <input class="form-control border-primary" type="email" id="email" name="email" placeholder="Enter your email address" value="<?php echo $data['email'] ?>">
                                                            <div class="error" id="email-error"></div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="password">Password</label>
                                                            <input class="form-control border-primary" type="password" id="password" name="password" placeholder="Create a password">
                                                            <div class="error" id="password-error"></div>
                                                        </div>

                                                        <div class="form-group mb-0">
                                                            <input class="form-control border-primary" type="submit" class="btn btn-primary" value="Save & Update">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- Setting Tab End -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                $(document).ready(function() {
                    $('#update-form').on('submit', function(e) {
                        e.preventDefault();
                        $('.error').text('');
                        const formData = {
                            name: $('#name').val().trim(),
                            email: $('#email').val().trim(),
                            password: $('#password').val().trim()
                        };

                        let valid = true;

                        if (!formData.name) {
                            $('#name-error').text('Full name is required.');
                            valid = false;
                        }
                        if (!formData.email) {
                            $('#email-error').text('Email is required.');
                            valid = false;
                        }
                        if (formData.password.length < 6) {
                            $('#password-error').text('Password must be at least 6 characters.');
                            valid = false;
                        }

                        if (!valid) return;

                        $.ajax({
                            url: 'update-details.php',
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire('Success', response.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Error', response.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error', 'An error occurred while registering.', 'error');
                            }
                        });
                    });
                });
            </script>
            <?php require 'include/footer.php'; ?>