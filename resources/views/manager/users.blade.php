
@extends('layouts.dashboard')

<div class="main-container" dir="ltr">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Users</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">DataTable</li>
								</ol>
							<button type="button" data-target="#login-modal" data-toggle="modal" class="btn btn-primary">Add user</button>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<div class="dropdown">
								<select class="form-control bg-light" onchange="location = this.value">
                <option value="">filter</option>
                <option value="{{ route('users', ['type' => App\Enums\UserTypeEnum::MANAGER->value]) }}">
                    manager
                </option>
                <option value="{{ route('users', ['type' => App\Enums\UserTypeEnum::OWNER->value]) }}">
                    owner 
                </option>
                <option value="{{ route('users', ['type' => App\Enums\UserTypeEnum::CUSTOMER->value]) }}">
					custrom
				</option>
             
            </select>
							</div>
						</div>
					</div>
				</div>
				<!-- Simple Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<h4 class="text-blue h4">user table</h4>
					</div>
					<div class="pb-20">
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th class="table-plus datatable-nosort">Name</th>
									<th>phoneNumber</th>
									<th>Address</th>
									<th>type</th>
									<th class="datatable-nosort">Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($users as $user)
									<tr>
									<td class="table-plus">{{$user->name}}</td>
									<td>{{$user->phone}}</td>
									<td>{{$user->address}}</td>
									<td>{{$user->type}}</td>
									<td>
					<button type="button" data-target="#deleteModal{{ $user->id }}" data-toggle="modal" class="btn btn-danger">Delete</button>
									
												<!-- Alert modal -->
					
							{{-- <div class="modal" id="alert-modal{{$user->id}}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" >
								<div class="modal-dialog modal-sm modal-dialog-centered">
									<div class="modal-content bg-danger text-white">
										<div class="modal-body text-center">
											<h3 class="text-white mb-15"><i class="fa fa-exclamation-triangle"></i> Alert</h3>
											<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
											tempor incididunt ut labore et dolore magna aliqua.</p>
												<a class="dropdown-item"class="btn btn-light" data-dismiss="modal"  href="{{route('user.destroy',['user' => $user->id])}}"><i class="dw dw-delete-3"></i> Delete</a>
										</div>
									</div>
								</div>
							</div> --}}
							 <!-- The Modal -->
                        <div class="modal" id="deleteModal{{ $user->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">DELETE user</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <div class="row px-3">
                                            Are you sure you want to delete the user?
                                        </div>
                                    </div>

                                    <!-- Modal footer -->
                                    <div class="modal-footer">
                                        <a href="{{route('user.destroy', ['user' => $user->id])}}"
                                            class="btn btn-danger mx-1">delete</a>

                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cancel</button>
                                    </div>
                                    </form>

                                </div>
                            </div>
                        </div>
							
					
																	</td>
								</tr>
								@endforeach
					
								
							</tbody>
						</table>
						
					</div>
				</div>
				<!-- Simple Datatable End -->
			
			</div>

		</div>
			<!-- Login modal -->
				
							
							<div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
								<div class="modal-dialog modal-dialog-centered">
									<div class="modal-content">
										<div class="login-box bg-white box-shadow border-radius-10">
											<div class="login-title">
												<h2 class="text-center text-primary">Login To DeskApp</h2>
											</div>
												
                        <form method="POST" action="{{ route('user.store') }}" >
                            @csrf

								<section>
									<div class="form-wrap max-width-600 mx-auto">
										
										<div class="form-group row">
											<label class="col-sm-4 col-form-label">Username*</label>
											<div class="col-sm-8">
												<input
                type="text"
                id="name"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required
                autofocus
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>


										</div>
										<div class="form-group row">
											<label class="col-sm-4 col-form-label">PhoneNumber*</label>
											<div class="col-sm-8">
												<input input
                type="tel"
                id="phone"
                name="phone"
                class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone') }}"
                required
            >
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>
										</div>
																				<div class="form-group row">
											<label class="col-sm-4 col-form-label">Address*</label>
											<div class="col-sm-8">
												<input
                type="text"
                id="address"
                name="address"
                class="form-control @error('address') is-invalid @enderror"
                value="{{ old('address') }}"
                
                autofocus
            >
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>
                                        
										
																				</div>
										<div class="form-group row">
											<label class="col-sm-4 col-form-label"> Password*</label>
											<div class="col-sm-8">
												<input  
                type="password"
                id="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>

										</div>
                                        <div class="form-group row">
											<label class="col-sm-4 col-form-label"> Password*</label>
											<div class="col-sm-8">
												<input  
                                                type="password"
                id="password_confirmation"
                name="password_confirmation"
                class="form-control"
                required
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
											</div>

										</div>
                                        <div class="col-md-6 col-sm-12">
									<label class="weight-600">Custom Radio</label>

									<div class="custom-control custom-radio mb-5">
										<input  type="radio"
										id="1"
                        name="type"
                        
                        value="{{App\Enums\UserTypeEnum::OWNER->value}}"
                        required  name="customRadio" class="custom-control-input"
                        >
										<label class="custom-control-label" for="1">   
											OWNER                 
                                   
									</div>
                                    
									</label>
									<div class="custom-control custom-radio mb-5">

										<input  type="radio"
                        name="type"
                        id="2"
                        value="{{App\Enums\UserTypeEnum::CUSTOMER->value}}"
                        required  name="customRadio" class="custom-control-input"
                        >
										<label class="custom-control-label" for="2">   
											CUSTOMER  
</div>               
                                        </label>
									
								</div>
										
        
									</div>
								</section>
								<div class="row">
									<div class="col-sm-12">
										<div class="input-group mb-0">
											<!--
												use code for form submit
												<input class="btn btn-primary btn-lg btn-block" type="submit" value="Sign In">
											-->
											<button type="submit" class="btn btn-primary btn-lg btn-block">Register</button>
										</div>
										
									</div>
								</div>
							
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    </form>
										</div>
									</div>
								</div>
							</div>
						</div>
	
	
	
	<!-- js -->
	<script src="../assets/scripts/core.js"></script>
	<script src="../assets/scripts/script.min.js"></script>
	<script src="../assets/scripts/process.js"></script>
	<script src="../assets/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script>