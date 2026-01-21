@extends('frontend.layouts.app')
@section('content')
<style>
  .current-location {
    margin-left: 25px;
  }

  .current-data {
    font-size: 17px;
    padding: 9px; 
  }

  .current-opening-page {
    padding: 15px 23px;
  }

  .opening-data {
    width: 60%;
    display: block;
    margin-left: auto;
    margin-right: auto;
  }

  .opening-msg {
    border: 1px solid;
    padding: 13px;
    margin-top: 20px;
    margin-bottom: 21px;
  }

  #btnApply {
    background-color: #6b8e78;
    border-color: #6b8e78;
    font-family: 'Sofia Pro';
    font-size: 18px;
  }
  .content{
    width: 50%;
    display: block;
    margin-left: auto;
    margin-right: auto;
  }

  @media only screen and (max-width: 1024px) {
    .opening-data {
      width: 100%;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }
  }
</style>
{{-- /opening form --}}
<div class="content">
  <!-- Dynamic Table with Export Buttons -->
  <div class="block block-rounded">
    <div class="block-content block-content-full">
      <!-- DataTables init on table by adding .js-dataTable-buttons class, functionality is initialized in js/pages/be_tables_datatables.min.js which was auto compiled from _js/pages/be_tables_datatables.js -->
      <table class="table table-bordered table-striped table-vcenter js-dataTable-full">
      <h3 class="emp-page-heading text-center">Current Opening</h3>
        <thead>
          <tr>
            <th class="text-center" style="width: 80px;">ID</th>
            <th>Date</th>
            <th class="d-none d-sm-table-cell" style="width: 15%;">Location</th>
             <th class="d-none d-sm-table-cell">Messages</th>
            {{-- <th style="width: 15%;">Action</th> --}}
          </tr>
        </thead>
        <tbody>
           <?php $solarSection =  DB::table('tblCurrentOpening')->where(array('intStatus'=>1))->select('*')->get(); ?>
            @foreach($solarSection as $var)
          <tr>
            <td class="text-center font-size-sm">{{($loop->index+1)}}</td>
            <td class="font-w600 font-size-sm">
              <?php echo $var->currentdate; ?>
            </td>
             <td class="font-w600 font-size-sm">
              <?php echo $var->currentlocation; ?>
            </td>
             <td class="font-w600 font-size-sm">
              <?php echo $var->currentparagraph; ?>
            </td>
            
            {{-- <td class="d-none d-sm-table-cell">
              @if($var->intStatus==1)
              <span class="badge badge-success">Enable</span>
              @else
              <span class="badge badge-danger">Disable</span>
              @endif
            </td> --}}
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  <!-- END Dynamic Table with Export Buttons -->
</div>
{{-- end --}}

@endsection