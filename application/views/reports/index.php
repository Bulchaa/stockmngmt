<?php
$this->load->view('templates/partials/page_start', array(
	'pt_eyebrow'     => 'Insights',
	'pt_title'       => 'Reports',
	'pt_small'       => 'Overview',
	'pt_description' => 'Order revenue collected per month for the selected year.',
	'pt_breadcrumb'  => array(
		'Home'    => base_url('dashboard'),
		'Reports' => NULL,
	),
));
?>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Filter by year',
		'ct_subtitle' => 'Pick the year you want to chart',
	)); ?>
	<div class="box-body">
		<form class="flex flex-wrap items-end gap-4" action="<?php echo base_url('reports/') ?>" method="POST">
			<div class="min-w-[180px]">
				<label for="select_year" class="mb-1.5 block text-sm font-semibold text-slate-700">Year</label>
				<select class="form-control" name="select_year" id="select_year">
					<?php foreach ($report_years as $key => $value): ?>
						<option value="<?php echo $value ?>" <?php if($value == $selected_year) { echo "selected"; } ?>><?php echo $value; ?></option>
					<?php endforeach ?>
				</select>
			</div>
			<button type="submit" class="btn btn-default">Submit</button>
		</form>
	</div>
</div>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Total Order Value - Report',
		'ct_subtitle' => 'Gross amount of orders placed each month',
	)); ?>
	<div class="box-body">
		<div class="chart">
			<canvas id="barChart" style="height:250px"></canvas>
		</div>
	</div>
</div>

<div class="box">
	<?php $this->load->view('templates/partials/card_head', array(
		'ct_title'    => 'Total Paid Orders - Report Data',
		'ct_subtitle' => 'Month-by-month breakdown for the selected year',
	)); ?>
	<div class="box-body">
		<table id="datatables" class="table table-bordered table-striped">
			<thead>
			<tr>
				<th>Month - Year</th>
				<th>Amount</th>
			</tr>
			</thead>
			<tbody>

				<?php foreach ($results as $k => $v): ?>
					<tr>
						<td><?php echo $k; ?></td>
						<td><?php

							echo $company_currency .' ' . $v;
							//echo $v;

						?></td>
					</tr>
				<?php endforeach ?>

			</tbody>
			<tbody>
				<tr>
					<th>Total Amount</th>
					<th>
						<?php //echo $company_currency . ' ' . array_sum($parking_data); ?>
						<?php echo array_sum($results); ?>
					</th>
				</tr>
			</tbody>
		</table>
	</div>
</div>

<?php $this->load->view('templates/partials/page_end'); ?>

<script type="text/javascript">

    $(document).ready(function() {
      $("#MainreportNav").addClass('active');
      $("#viewreportNav").addClass('active');
    }); 

    var report_data = <?php echo '[' . implode(',', $results) . ']'; ?>;
    

    $(function () {
    /* ChartJS
     * -------
     * Here we will create a few charts using ChartJS
     */
     var areaChartData = {
      labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [
        {
          label               : 'Electronics',
          fillColor           : 'rgba(210, 214, 222, 1)',
          strokeColor         : 'rgba(210, 214, 222, 1)',
          pointColor          : 'rgba(210, 214, 222, 1)',
          pointStrokeColor    : '#c1c7d1',
          pointHighlightFill  : '#fff',
          pointHighlightStroke: 'rgba(220,220,220,1)',
          data                : report_data
        }
      ]
    }

    //-------------
    //- BAR CHART -
    //-------------
    var barChartCanvas                   = $('#barChart').get(0).getContext('2d')
    var barChart                         = new Chart(barChartCanvas)
    var barChartData                     = areaChartData
    barChartData.datasets[0].fillColor   = '#00a65a';
    barChartData.datasets[0].strokeColor = '#00a65a';
    barChartData.datasets[0].pointColor  = '#00a65a';
    var barChartOptions                  = {
      //Boolean - Whether the scale should start at zero, or an order of magnitude down from the lowest value
      scaleBeginAtZero        : true,
      //Boolean - Whether grid lines are shown across the chart
      scaleShowGridLines      : true,
      //String - Colour of the grid lines
      scaleGridLineColor      : 'rgba(0,0,0,.05)',
      //Number - Width of the grid lines
      scaleGridLineWidth      : 1,
      //Boolean - Whether to show horizontal lines (except X axis)
      scaleShowHorizontalLines: true,
      //Boolean - Whether to show vertical lines (except Y axis)
      scaleShowVerticalLines  : true,
      //Boolean - If there is a stroke on each bar
      barShowStroke           : true,
      //Number - Pixel width of the bar stroke
      barStrokeWidth          : 2,
      //Number - Spacing between each of the X value sets
      barValueSpacing         : 5,
      //Number - Spacing between data sets within X values
      barDatasetSpacing       : 1,
      //String - A legend template
      legendTemplate          : '<ul class="<%=name.toLowerCase()%>-legend"><% for (var i=0; i<datasets.length; i++){%><li><span style="background-color:<%=datasets[i].fillColor%>"></span><%if(datasets[i].label){%><%=datasets[i].label%><%}%></li><%}%></ul>',
      //Boolean - whether to make the chart responsive
      responsive              : true,
      maintainAspectRatio     : true
    }

    barChartOptions.datasetFill = false
    barChart.Bar(barChartData, barChartOptions)
  })
  </script>
