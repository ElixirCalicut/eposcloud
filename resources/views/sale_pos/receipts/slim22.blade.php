<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            .body{
                padding:20px;
            }
            .img1{
                width:60%;
                height:150px;
            }
            .main_div{
                display: flex;
                flex-direction:row ;
                margin-bottom:5px;
                
            }
            .address{
                font-family: 'Calibri',sans-serif;
                font-size: 21px;
                font-weight: 600;
                margin-left: 15px;
                display: flex;
                align-items: center;
                text-align: center;
                margin-top:60px;
            }
            .second_div{
                border-top: 2px dashed #e3e2e2;
                padding:10px;
                display: flex;
               flex-direction: column;
                flex-wrap: wrap;
               justify-content: center;
                align-content: center;
            }
            .heading{
                font-family: 'Calibri',sans-serif;
                font-size: 24px;
                font-weight: 600;
             
                display: flex;
                align-items: center;
                text-align: center;
             
            }
            .heading1{
                font-family: 'Calibri',sans-serif;
                font-size: 24px;
                font-weight: 600;
                margin-left: 4px;
                margin-bottom :10px;
                display: flex;
                align-items: center;
                text-align: center;
             
            }
            .third_div{
                display: flex;
             flex-direction: row;
             
            }
            .description{
                font-family: 'Inter',sans-serif;
                font-size: 17px;
                font-weight: 600;
                margin-bottom:13px; 
               
            }
            .description_span{
                font-family: 'Calibri',sans-serif;
                font-weight:300;
                font-size:17px;
             
            }
            .des{
                display:flex;
                flex-direction: column;
                
            }
            .table1,th,td{
                border : 2px solid #e3e2e2;
                
                border-collapse: collapse;
            }
            .table_th{
                font-family: 'Calibri',sans-serif;
                font-size:17px;
                font-weight:600;
                text-align: center;

            }
            .table_td{
                font-family: 'Calibri',sans-serif;
                font-size:17px;
                text-align: center;
                font-weight: 400;
            }
            .footer{
                border-top:0.5px solid black;
                margin-top:50%;
                display: flex;
                flex-direction: row;
                 justify-content: flex-end; /* Add this line to align to the right */
            }
            .footer_div{
                display:flex;
                flex-direction: column;
                margin-top:20px;
                
            }
            .footer_label{
                font-family: 'Calibri',sans-serif;
                font-weight:700;
                font-size:20px;
                margin-bottom: 10px;
            }
            .footer_label2{
                font-family: 'Calibri',sans-serif;
                font-size:15px;
                font-weight:400;
                margin-bottom:25px;
            }
            .footer_label3{
                font-family: 'Calibri',sans-serif;
                font-size:15px;
                font-weight:400;
                color: #014D4E;
                
            }
            .description_footer{
                font-family: 'Inter',sans-serif;
                font-size: 17px;
                font-weight: 600;
                
            }
            .image_footer{
                position:relative;
                height:30px;
                width: 150px;
                top:6px;
            }
            .footer_sign{
                border-top :0.5px dashed black;
                width:300px;
                
            }
            .footer1{
                display:flex;
                flex-direction: row;
                margin-top:20px;
            }
            .image_footer1{
                position:relative;
                top:11px;
            }
        </style>
    </head>
    <body class="body">
      <div class="main_div">
          @if(!empty($receipt_details->logo))
        <img src="{{ $receipt_details->logo }}" class="img1"/>
        	@endif
        	@if(!empty($receipt_details->display_name))
        <label class="address">{!! $receipt_details->display_name !!} ,  {!! $receipt_details->address !!}</label>
        
        @endif
      </div>
      <div class="second_div">
       <label class="heading1">TAX INVOICE</label>
       <label class="heading">VATIN : OM1100031035</label>
      </div>
      <div class="third_div">
        <div class="des">
            @if(!empty($receipt_details->invoice_no))
        <label class="description">Invoice No &nbsp; &nbsp; : <span class="description_span"> {!!$receipt_details->invoice_no ?? ''!!}</span></label>
        @endif
        <label class="description">A/c Code &nbsp; &nbsp; &nbsp; : <span class="description_span">WL </span></label>
        <label class="description">Customer &nbsp; &nbsp; &nbsp;: <span class="description_span">{!!$receipt_details->customer_info_address ?? ''!!}</span></label>
        <label class="description">Cust VATIN &nbsp; &nbsp;: <span class="description_span">OM1100275195 </span></label>
        </div>
         <div class="des" style="margin-left: auto;">
            <label class="description">Invoice Date &nbsp; &nbsp; : <span class="description_span">{{$receipt_details->date_label}}</b> {{$receipt_details->invoice_date}} </span></label>
            @if(!empty($receipt_details->due_date_label))
            <label class="description">{{$receipt_details->due_date_label}}&nbsp; &nbsp;: <span class="description_span">{{$receipt_details->due_date ?? ''}} </span></label>
            @endif
            <label class="description">LPO Number&nbsp; &nbsp; &nbsp;: <span class="description_span"></span></label>
            <label class="description">LPO Date &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; : <span class="description_span"></b> {{$receipt_details->invoice_date}} </span></label>
            </div>
      </div>
      <div>
        <table class="table1" style="width: 100%;">
            <tbody>
                <tr style="height:40px"> 
                    <th class="table_th"> SI </th>
                    <th class="table_th">{{$receipt_details->table_product_label}}</th>
                    <th class="table_th">{{$receipt_details->table_qty_label}}</th>
                    <th class="table_th">{{$receipt_details->table_unit_price_label}}</th>
                   
                    <th class="table_th">{{$receipt_details->line_tax_label}}</th>
                    <th class="table_th">{{$receipt_details->table_unit_price_label}} (@lang('product.inc_of_tax'))</th>
                    <th class="table_th">{{$receipt_details->table_subtotal_label}}</th>
                </tr>
                @foreach($receipt_details->lines as $key => $line)
               <tr style="height:50px">
                   
                <td class="table_td">{{$key + 1}}</td>
                <td class="table_td" style="font-weight: 500;">{{$line['name']}} {{$line['product_variation']}} {{$line['variation']}} </td>
                <td class="table_td">{{$line['quantity']}} {{$line['units']}}</td>
                <td class="table_td">{{$line['unit_price_before_discount']}}</td>
              
                <td class="table_td">	{{$line['tax']}} {{$line['tax_name']}}</td>
                <td class="table_td">{{$line['unit_price_inc_tax']}}</td>
                <td class="table_td">{{$line['line_total']}}</td>
                
            </tr>
            @endforeach
            <tr style="height:6px">
                
            </tr>
            </tbody>
        </table>
      </div>
     <style>
    /* Add this style to reduce the space after the table */
    div + div {
        margin-top: -20px; /* Adjust the value as needed */
    }
</style>


      <div class="footer">
          <div class="footer_div">
              @if(!empty($receipt_details->total_in_words))
            <label  class="footer_label">({{$receipt_details->total_in_words}})</label> @endif
            @if(!empty($receipt_details->footer_text))
            <label class="footer_label2">{!! $receipt_details->footer_text !!}</label> @endif
            <!--<label class="footer_label3">The above mentioned goods are received in good condition. </label>-->
            <!--<label class="footer_label3">Goods once sold will not be taken back or exchanged in any condition.</label>-->
          </div>
          <div class="footer_div">
           <label class="description">TOTAL EXCLUDING VAT&nbsp; &nbsp; : <span class="description_span" style="font-weight:600">&nbsp; {{$receipt_details->subtotal_exc_tax}}</span></label>
           
            <!-- Display individual taxes if available, excluding VAT -->
    @if(!empty($receipt_details->taxes))
        @foreach($receipt_details->taxes as $taxLabel => $taxAmount)
            @if(strtoupper($taxLabel) !== 'VAT') <!-- Exclude VAT from display -->
                  @endif
        @endforeach
    @endif
                <label class="description">{{ strtoupper($taxLabel) }}&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;: <span class="description_span" style="font-weight:600">&nbsp; &nbsp;{{$taxAmount}}</span></label>
      
      
            <label class="description">TOTAL WITH VAT (RO)&nbsp; &nbsp; &nbsp; : <span class="description_span" style="font-weight:600">&nbsp;&nbsp;{{$receipt_details->total}}</span></label>
          </div>
      </div>

     <div class="footer1" style="margin-top: 40px;">
    <div class="footer_sign">
        <label class="description" style="text-align: center;">Buyer Signature</label>
    </div>
    <div class="footer_sign" style="margin-left: auto;">
        <label class="description" style="text-align: center; position: relative; top: -8px;">Seller's Signature</label>
    </div>
</div>
      
      
    </body>
</html>