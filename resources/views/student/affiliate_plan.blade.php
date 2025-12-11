@extends('layouts.app')
@section('content')
    <main>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section id="banner" class="home_banner mt-5">
            <div class="container py-5 h-100">
                @include('layouts.notification')
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col col-xl-12">
                        <div class="card" style="border-radius: 1rem;">
                            <h3 style="text-align: center">GoLearnBangladesh Affiliate Income Plan</h3>
                            <div class="row g-0">
                                <div class="table-responsive">
                                    <table class="table w-100">
                                        <thead>
                                            <tr>
                                                <th scope="col">Sells</th>
                                                <th scope="col">Hired</th>
                                                <th scope="col">Income Percent(%)</th>
                                                <th scope="col">Bonus</th>
                                                <th scope="col">Designation</th>
                                                <th scope="col">Incentive</th>
                                                <th scope="col">Royalty</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <th scope="row">10</th>
                                                <td>0</td>
                                                <td>9% personal</td>
                                                <td>3.2%</td>
                                                <td>Sales Officer</td>
                                                <td>Chines/Lunch</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">20</th>
                                                <td>6</td>
                                                <td>9% personal</td>
                                                <td>3.2%</td>
                                                <td>Sales Executive</td>
                                                <td>Buffet</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">20</th>
                                                <td>10</td>
                                                <td>9% personal</td>
                                                <td>3.2%</td>
                                                <td>Marketing Officer</td>
                                                <td>Fantasy Kingdom</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <th scope="row">50</th>
                                                <td>16</td>
                                                <td>9% personal</td>
                                                <td>3.2%</td>
                                                <td>Marketing Manager</td>
                                                <td>Day long Resort Tour</td>
                                                <td>1.29%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@stop
