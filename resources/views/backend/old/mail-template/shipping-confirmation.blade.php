<div style="font-family:Verdana,Arial;font-weight:normal;margin:0;padding:0;text-align:left;color:#333333;background-color:#ebebeb;background:#ebebeb;font-size:12px">
	<table width="100%" cellpadding="0" cellspacing="0" border="0" id="m_2007080326509468999background-table" style="border-collapse:collapse;padding:0;margin:0 auto;background-color:#ebebeb;font-size:12px">
		<tbody>
			<tr>
				<td valign="top" align="center" style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:0;margin:0;width:100%">
					<table cellpadding="0" cellspacing="0" border="0" align="center" style="border-collapse:collapse;padding:0;margin:0 auto;width:600px">
						<tbody>
							<tr>
								<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:0;margin:0">
									<table cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;padding:0;margin:0;width:100%">
										<tbody>
											<tr>
												<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:15px 0px 10px 5px;margin:0">
													<a href="https://www.identerprises.co.in/" style="color:#3696c2;float:left;display:block;margin: 0 auto;width: 100%;" target="_blank" >
													<img width="115" height="82" src="https://www.identerprises.co.in/public/images/logo.png" alt="ID Enterprises" border="0" style="outline:none;text-decoration:none;display: block;margin: 0 auto;" ></a>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
							<tr>
								<td valign="top" style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:5px;margin:0;border:1px solid #ebebeb;background:#fff">
									<table cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;padding:0;margin:0;width:100%">
										<tbody>
											<tr>
												<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:0;margin:0">
													<table cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;padding:0;margin:0">
														<tbody>
															<tr>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:0 1%;margin:0;background:#e1f0f8;border-right:1px dashed #c3ced4;text-align:center;width:58%">
																	<h1 style="font-family:Verdana,Arial;font-weight:700;font-size:16px;margin:1em 0;line-height:20px;text-transform:uppercase;margin-top:25px">Your order has been shipped Out.</h1>
																	<p style="font-family:Verdana,Arial;font-weight:normal;line-height:20px;margin:1em 0">Your order shipment details are below. Thank you again for your business.</p>
																</td>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:2%;margin:0;background:#e1f0f8;width:40%">
																	<h4 style="font-family:Verdana,Arial;font-weight:bold;margin-bottom:5px;font-size:12px;margin-top:13px">Order Questions?</h4>
																	<p style="font-family:Verdana,Arial;font-weight:normal;font-size:11px;line-height:17px;margin:1em 0">
																		<b>Call Us:</b>
																		<a href="tel:9999739739" style="color:#3696c2;text-decoration:underline" target="_blank">9999739739</a><br><b>Email:</b> <a href="mailto:info@identerprises.co.in" style="color:#3696c2;text-decoration:underline" target="_blank">info@identerprises.co.in</a>
																	</p>
																</td>
															</tr>
														</tbody>
													</table>
												</td>
											</tr>
											<tr>
												<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:5px 15px;margin:0;text-align:center">
													<h3 style="font-family:Verdana,Arial;font-weight:normal;font-size:17px;margin-bottom:10px;margin-top:15px">Your order <span>#<?php echo $orderData->strOrderID; ?></span></h3>
													<?php date_default_timezone_set('Asia/Kolkata'); ?>
													<p style="font-family:Verdana,Arial;font-weight:normal;font-size:11px;margin:1em 0 15px"><b>Placed on <?php echo date("F j, Y, g:i a", strtotime($orderData->dtCreated)); ?> IST</b></p>
													<p style="font-family:Verdana,Arial;font-weight:normal;font-size:11px;margin:1em 0 15px"><b>Delivery Partner</b> - <?php echo DB::table('tblDeliveryPartner')->where('intID', $orderData->intDeliveryPartner)->pluck('strName')->first(); ?> </p>
													<p style="font-family:Verdana,Arial;font-weight:normal;font-size:11px;margin:1em 0 15px"><b>Tracking Number</b> - <?php echo $orderData->strTrackingID; ?></p>
													<p style="font-family:Verdana,Arial;font-weight:normal;font-size:11px;margin:1em 0 15px"><b>Track from Here</b> - <?php echo DB::table('tblDeliveryPartner')->where('intID', $orderData->intDeliveryPartner)->pluck('strWebsite')->first(); ?> </p>
												</td>
											</tr>
											<tr>
												<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:0;margin:0">
													<table cellspacing="0" cellpadding="0" border="0" width="650" style="border:1px solid #eaeaea;border-collapse:collapse;padding:0;margin:0;width:100%">
														<thead>
															<tr>
																<th align="left" bgcolor="#EAEAEA" style="font-size:13px;padding:3px 9px;font-family:Verdana,Arial;font-weight:normal">Item</th>
																<th align="left" bgcolor="#EAEAEA" style="font-size:13px;padding:3px 9px;font-family:Verdana,Arial;font-weight:normal">Sku</th>
																<th align="center" bgcolor="#EAEAEA" style="font-size:13px;padding:3px 9px;font-family:Verdana,Arial;font-weight:normal">Qty</th>
																<th align="right" bgcolor="#EAEAEA" style="font-size:13px;padding:3px 9px;font-family:Verdana,Arial;font-weight:normal">Subtotal</th>
															</tr>
														</thead>
														<tbody bgcolor="#F6F6F6">
															<?php $prdCartSubTotalPrice = 0; ?>
														    <?php foreach($cartDataDetails as $cartDetailskey => $cartDetailsval): ?>
																<?php $prdData = DB::table('tblProduct')->select('*')->where(array('intID'=> $cartDetailsval->intProductID, 'intStatus'=>1))->first(); ?>
    															<tr>
    																<td align="left" valign="top" style="font-size:11px;padding:3px 9px;border-bottom:1px dotted #cccccc;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
    																	<strong style="font-size:11px;font-family:Verdana,Arial;font-weight:normal"><?php echo $prdData->strName; ?></strong>
    																</td>
    																<td align="left" valign="top" style="font-size:11px;padding:3px 9px;border-bottom:1px dotted #cccccc;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0"><?php echo $prdData->strSKU; ?></td>

    																<td align="center" valign="top" style="font-size:11px;padding:3px 9px;border-bottom:1px dotted #cccccc;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
    																	<span style="font-family:&quot;Helvetica Neue&quot;,Verdana,Arial,sans-serif"><?php echo $cartDetailsval->intQuantity; ?></span>            
    																</td>
    																
																	<?php if($prdData->strDiscountedPrice != 0 && !is_null($prdData->strDiscountedPrice) && $prdData->strDiscountedPrice!=""): ?>
																	<?php $prdCartFinalPrice = $prdData->strDiscountedPrice*$cartDetailsval->intQuantity ; ?>
																	<?php $prdCartSubTotalPrice+= $prdCartFinalPrice; ?>
																		<td align="right" valign="top" style="font-size:11px;padding:3px 9px;border-bottom:1px dotted #cccccc;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">Rs. <?php echo $prdCartFinalPrice; ?></td>		
																	<?php else: ?>	
																	<?php $prdCartFinalPrice = $prdData->strMRP*$cartDetailsval->intQuantity ; ?>	
																	<?php $prdCartSubTotalPrice+= $prdCartFinalPrice; ?>	
																		<td align="right" valign="top" style="font-size:11px;padding:3px 9px;border-bottom:1px dotted #cccccc;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">Rs. <?php echo $prdCartFinalPrice; ?></td>							
																	<?php endif; ?>
    															</tr>
														    <?php endforeach; ?>
														</tbody>
														<tbody>
															<tr>
																<td colspan="3" align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	Subtotal                    
																</td>
																<td align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	<span style="font-family:&quot;Helvetica Neue&quot;,Verdana,Arial,sans-serif">Rs.<?php echo $prdCartSubTotalPrice; ?></span>                    
																</td>
															</tr>
															<tr style="padding-bottom:5px">
																<td colspan="3" align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	Shipping &amp; Handling                    
																</td>
																<td align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	<span style="font-family:&quot;Helvetica Neue&quot;,Verdana,Arial,sans-serif">Rs.0.00</span>                    
																</td>
															</tr>
															<tr>
																<td colspan="3" align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	<strong style="font-family:Verdana,Arial;font-weight:normal">Grand Total</strong>
																</td>
																<td align="right" style="padding:3px 9px;font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;margin:0">
																	<strong style="font-family:Verdana,Arial;font-weight:normal"><span style="font-family:&quot;Helvetica Neue&quot;,Verdana,Arial,sans-serif">Rs.<?php echo $prdCartSubTotalPrice; ?></span></strong>
																</td>
															</tr>
														</tbody>
													</table>
													<table cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;padding:0;margin:0;width:100%">
														<tbody>
															<tr>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:10px 15px 0;margin:0;padding-top:10px;text-align:left">
																	<h6 style="font-family:Verdana,Arial;font-weight:700;font-size:12px;margin-bottom:0px;margin-top:5px;text-transform:uppercase">Bill to:</h6>
																	<p style="font-family:Verdana,Arial;font-weight:normal;font-size:12px;line-height:18px;margin-bottom:15px;margin-top:2px"><span><?php echo $orderData->strFirstName.', '.$orderData->strLastName; ?><br>
																		<?php echo $orderData->strAddress1.', '.$orderData->strAddress2; ?><br>
																		<?php echo $orderData->strCity.', '.DB::table('tblState')->where('intStateID', $orderData->intState)->pluck('txtName')->first(); ?><br>
																		India<br>
																		T: <?php echo $orderData->strPhone; ?>
																		</span>
																	</p>
																	
																</td>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:10px 15px 0;margin:0;padding-top:10px;text-align:left">
																	<h6 style="font-family:Verdana,Arial;font-weight:700;font-size:12px;margin-bottom:0px;margin-top:5px;text-transform:uppercase">Ship to:</h6>
																	<p style="font-family:Verdana,Arial;font-weight:normal;font-size:12px;line-height:18px;margin-bottom:15px;margin-top:2px"><span><?php echo $orderData->strFirstName.', '.$orderData->strLastName; ?><br>
																		<?php echo $orderData->strAddress1.', '.$orderData->strAddress2; ?><br>
																		<?php echo $orderData->strCity.', '.DB::table('tblState')->where('intStateID', $orderData->intState)->pluck('txtName')->first(); ?><br>
																		India<br>
																		T: <?php echo $orderData->strPhone; ?>
																		</span>
																	</p>
																</td>
															</tr>
															<tr>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:10px 15px 0;margin:0;text-align:left;padding-bottom:10px">
																	<h6 style="font-family:Verdana,Arial;font-weight:700;text-align:left;font-size:12px;margin-bottom:0px;margin-top:5px;text-transform:uppercase">Shipping method:</h6>
																	<p style="font-family:Verdana,Arial;font-weight:normal;text-align:left;font-size:12px;margin-top:2px;margin-bottom:30px;line-height:18px;padding:0">Free Shipping - Free</p>
																</td>
																<td style="font-family:Verdana,Arial;font-weight:normal;border-collapse:collapse;vertical-align:top;padding:10px 15px 0;margin:0;text-align:left;padding-bottom:10px">
																	<h6 style="font-family:Verdana,Arial;font-weight:700;text-align:left;font-size:12px;margin-bottom:0px;margin-top:5px;text-transform:uppercase">Payment method:</h6>
																	<p style="font-family:Verdana,Arial;font-weight:normal;text-align:left;font-size:12px;margin-top:2px;margin-bottom:30px;line-height:18px;padding:0">Credit &amp; Debit Cards, Net Banking &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
																</td>
															</tr>
														</tbody>
													</table>
												</td>
											</tr>
										</tbody>
									</table>
								</td>
							</tr>
						</tbody>
					</table>
					<h5 style="font-family:Verdana,Arial;font-weight:normal;text-align:center;font-size:22px;line-height:32px;margin-bottom:75px;margin-top:30px">Thank you, Identerprises!</h5>
				</td>
			</tr>
		</tbody>
	</table>
	<div class="yj6qo"></div>
	<div class="adL">
	</div>
</div>