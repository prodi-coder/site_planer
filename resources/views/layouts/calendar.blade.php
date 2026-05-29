@extends('layouts.planer.index')
@section('main')
    <div class="calendar-container">
        <!-- هدر -->
        <div class="calendar-header">
            <button class="cal-btn">‹</button>

            <div class="calendar-title">
                <span>بهمن</span>
                <span>۱۴۰۲</span>
            </div>

            <button class="cal-btn">›</button>
        </div>
        <!-- روزهای هفته -->
        <div class="calendar-weekdays">
            <div>شنبه</div>
            <div>یکشنبه</div>
            <div>دوشنبه</div>
            <div>سه‌شنبه</div>
            <div>چهارشنبه</div>
            <div>پنجشنبه</div>
            <div>جمعه</div>
        </div>
        <!-- روزهای ماه (فیک) -->
        <div class="calendar-days">
            <div class="empty"></div>
            <div class="empty"></div>

            <div>
                <span class="shamsi">1</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">2</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">3</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div class="today">
                <div>
                    <span class="shamsi">4</span>
                    <span class="over-date">
                        <span class="miladi">22</span>
                        <span class="ghamrari">11</span>
                    </span>
                </div>
            </div>
            <div>
                <span class="shamsi">5</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">6</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">7</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">8</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">9</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">10</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">11</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">12</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">13</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">14</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>
                <span class="shamsi">15</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>16</div>
            <div>17</div>
            <div>18</div>
            <div>19</div>
            <div>20</div>
            <div>21</div>

            <div>
                <span class="shamsi">22</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>23</div>
            <div>24</div>
            <div>25</div>
            <div>26</div>
            <div>27</div>
            <div>28</div>

            <div>
                <span class="shamsi">29</span>
                <span class="over-date">
                    <span class="miladi">22</span>
                    <span class="ghamrari">11</span>
                </span>
            </div>
            <div>30</div>
        </div>
    </div>
@endsection
