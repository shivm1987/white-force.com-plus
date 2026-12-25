@extends('master.master')
@section('title', 'Candidate Dashboard')
@section('content')
<style>
  .hidden {
    display: none;
  }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="content-body">
  <div class="container-fluid">
    <div class="col-xl-12 col-lg-12">
      <div class="card">
        <div class="card-header bg-primary">
          <h4 class="card-title" style="color:white">Generate Job API Key</h4>
          <button class="btn btn-light btn-sm">
            <a href="{{ url('home') }}">
              <span class="btn-start text-info">
                <i class="fa fa-angle-double-left color-info"></i>
              </span>Back</a>
          </button>
        </div>
        <div class="card-body">
          <div class="basic-form">
            <form action="https://happiestresume.com/api/generate-api-key"
              method="POST" enctype="multipart/form-data" class="mt-3">
              @csrf
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">Enter Client Name</label>
                <div class="col-sm-6">
                  <input name="client_name" class="form-control"
                    placeholder="Enter Client Name" type="text">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label"></label>
                <div class="col-sm-6 my-2">
                  <button type="submit"
                    class="btn btn-primary  w-100">Generate</button>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
    <div class="col-xl-12 col-lg-12">
      <div class="card">
        <div class="card-body">
          <table id="example" class="table table-hover table-bordered ">
            <thead class="bgl bgl-dark">
              <tr>
    
                <th scope="col" class="ps-4" style="width: 50px;">
                  <div class="form-check font-size-16">S.No.</div>
                </th>
                <th scope="col">Client Name</th>
                <th scope="col">Api Key</th>
                {{--  <th scope="col">Is Active</th>  --}}
              </tr>
            </thead>
    
            <tbody>
              @foreach ($apiKeys as $i => $apiKey)
              <tr>
                <th scope="row" class="ps-4">
                  <div class="form-check font-size-16">
                    {{ $i + 1 + ($apiKeys->currentPage() - 1) * $apiKeys->perPage() }}
                  </div>
                </th>
                <td>{{ $apiKey->client_name ?? 'Na' }}</td>
                <td>{{ $apiKey->api_key ?? 'Na' }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
    
        {{ $apiKeys->appends($_GET)->links() }}
      </div>
    </div>
  </div>
</div>
<script>
  document.getElementById('section').addEventListener('change', function() {
        const imageInsertDiv = document.getElementById('heading');
        if (this.value === 'corporate-announcment') {
        imageInsertDiv.style.display = 'block';
        } else {
        imageInsertDiv.style.display = 'none';
        }
        });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


@endsection