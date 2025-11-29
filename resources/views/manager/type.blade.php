@extends('layouts.dashboard')
@section('title')
type
@endsection
<div class="main-container" dir="ltr">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Type Real ESTate</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">DataTable</li>
								</ol>
							<button type="button" data-target="#add-modal" data-toggle="modal" class="btn btn-primary">Add type</button>
							</nav>
						</div>
					
					</div>
				</div>
				<!-- Simple Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<h4 class="text-blue h4">typeRealEstates table</h4>
					</div>
					<div class="pb-20">
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th class="table-plus datatable-nosort">id</th>
									<th>name </th>
									
									<th class="datatable-nosort">Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($type as $value)
									<tr>
									<td class="table-plus">{{$value->id}}</td>
									<td>{{$value->name}}</td>
									<td>
	<button type="button" data-target="#deleteModal{{ $value->id }}" data-toggle="modal" class="btn btn-danger">Delete</button>
										<button type="button" data-target="#editModal{{ $value->id }}" data-toggle="modal" class="btn btn-info">edit</button>

												<!-- Alert modal -->
					
							{{-- <div class="modal" id="delet{{$image->id}}" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" >
								<div class="modal-dialog modal-sm modal-dialog-centered">
									<div class="modal-content bg-danger text-white">
										<div class="modal-body text-center">
											<h3 class="text-white mb-15"><i class="fa fa-exclamation-triangle"></i> Alert</h3>
											<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
											tempor incididunt ut labore et dolore magna aliqua.</p>
												<a class="dropdown-item"class="btn btn-light" data-dismiss="modal"  href="{{route('image.destroy',['image' => $image->id])}}"><i class="dw dw-delete-3"></i></a>
										</div>
									</div>
								</div>
							</div> --}}
							 <!-- The Modal -->
                        <div class="modal" id="deleteModal{{ $value->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">DELETE Address</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <!-- Modal body -->
                                    <div class="modal-body">
                                        <div class="row px-3">
                                            Are you sure you want to delete the type?
                                        </div>
                                    </div>

                                    <!-- Modal footer -->
                                    <div class="modal-footer">
                                        <a href="{{route('type.destroy', ['type' => $value->id])}}"
                                            class="btn btn-danger mx-1">delete</a>

                                        <button type="button" class="btn btn-secondary"
                                            data-dismiss="modal">Cancel</button>
                                    </div>
                                    </form>

                                </div>
                            </div>
                        </div>
						  <!-- The Modal -->
                        <div class="modal" id="editModal{{ $value->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">EDIT type</h4>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>

                                    <form method="POST" action="{{ route('type.update', ['type' => $value->id]) }}">
                                        @csrf
                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <div class="row">
                                                <input type="text" class="form-control" id="name"
                                                    placeholder="Enter name" name="name" value="{{ $value->name }}">
                                               
                                            </div>
                                        </div>

                                        <!-- Modal footer -->
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-info mx-1">Edit</button>
                                            <button type="button" class="btn btn-danger"
                                                data-dismiss="modal">Close</button>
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
			<!-- add modal -->
				
							
							<div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
								<div class="modal-dialog modal-dialog-centered">
									<div class="modal-content">
										<div class="login-box bg-white box-shadow border-radius-10">
											<div class="login-title">
												<h2 class="text-center text-primary">add new type</h2>
											</div>
												
                        <form method="POST"action="{{route('type.store')}}"  >
                            @csrf

								<section>

                                        <div class="form-group row">
											<label class="col-sm-4 col-form-label"> name type*</label>
											<div class="col-sm-8">
												<input  
type="text" name="name"
                class="form-control"
                required
                placeholder="add type "
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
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
											<button type="submit" class="btn btn-primary btn-lg btn-block">add</button>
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