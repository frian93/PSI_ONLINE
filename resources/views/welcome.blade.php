@extends('layout.app')
@section('title', 'RS Form')
@section('content')
<style>
    .header-left,
    .header-right {
        border: 1px solid #000;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;

        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
        font-weight: 700;
    }

    .header-left {
        letter-spacing: 0.5px;
    }

    .header-right {
        background-color: #000;
        color: #fff;
        letter-spacing: 2px;
        /* key for matching screenshot */
    }
</style>
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Launch demo modal
</button>


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 30px !important;">
                <div class="row">
                    <div class="col-8 header-left">
                        <span>CAMERAHAUS INC.</span>
                    </div>

                    <div class="col-4 header-right">
                        <span>TRANSFER STOCKS</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-7 header-left"></div>
                    <div class="col-1 header-left"></div>
                    <div class="col-2 header-left"></div>
                    <div class="col-2 header-left"></div>
                </div>
            </div>
        
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
@endsection