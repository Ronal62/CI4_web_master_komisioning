<?php foreach ($formkp as $key => $value) : ?>
<!DOCTYPE html>
    <html>
        <head>
            <title>Data Komisioning Keypoint</title>
        </head>
    <body>
        <div>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td></td>
                </tr>
            </table>
            <h2 align="center">HASIL KOMISIONING KEYPOINT </h2>
            <table border="0" cellpadding="3" cellspacing="0">
                <tbody> 
                    <tr>
                        <td width="100">NAMA</td>
                        <td width="400"> : <?=$value->nama_lbs?> (<?=$value->nama_sec?>) / (<?=$value->jenis_komkp?>)</td>
                    </tr>
                    <tr>
                        <td width="100">TANGGAL</td>
                        <td width="400"> : <?=date("d-m-Y", strtotime($value->tgl_komisioning))?></td>
                    </tr>
                    <tr>
                        <td width="100">RTU/MOD</td>
                        <td width="400"> : <?=$value->nama_merklbs?> / <?=$value->nama_modem?></td>
                    </tr>
                    <tr>
                        <td width="100">GI/PENY</td>
                        <td width="400"> : <?=$value->nama_gi?> / <?=$value->nama_peny?></td>
                    </tr>
                    <tr>
                        <td width="100">STATUS</td>
                        <td width="400"></td>
                    </tr>
                </tbody>
            </table>
            <table border="1" cellpadding="3" cellspacing="0">
                <tr>
                    <td width="80">CB (O)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_cb;
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_1")+1;
                            if ($hasil) {
                                echo "OK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_2");
                            if ($hasil) {
                                echo ",NOK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_3");
                            if ($hasil) {
                                echo ",LOG ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                    <td width="80">CB (C)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_cb;
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_1");
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">CB2 (O)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_cb2;
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_1")+1;
                            if ($hasil) {
                                echo "OK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_2");
                            if ($hasil) {
                                echo ",NOK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_3");
                            if ($hasil) {
                                echo ",LOG ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "open_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                    <td width="80">CB2 (C)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_cb2;
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_1");
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "close_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">LR (L)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_lr;
                        if ($datanya) {
                            $hasil = strpos($datanya, "local_1")+1;
                            if ($hasil) {
                                echo "OK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "local_2");
                            if ($hasil) {
                                echo ",NOK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "local_3");
                            if ($hasil) {
                                echo ",LOG ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "local_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                    <td width="80">LR (R)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_lr;
                        if ($datanya) {
                            $hasil = strpos($datanya, "remote_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "remote_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "remote_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "remote_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">DOOR (O)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_door;
                        if ($datanya) {
                            $hasil = strpos($datanya, "dropen_1")+1;
                            if ($hasil) {
                                echo "OK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dropen_2");
                            if ($hasil) {
                                echo ",NOK ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dropen_3");
                            if ($hasil) {
                                echo ",LOG ";
                            }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dropen_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                    <td width="80">DOOR (C)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_door;
                        if ($datanya) {
                            $hasil = strpos($datanya, "drclose_1");
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "drclose_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "drclose_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "drclose_4");
                            if ($hasil) {
                                echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">ACF (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_acf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "acnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">ACF (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_acf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "acfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "acfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">DCD (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_dcd;
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">DCD (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_dcd;
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">DCF (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_dcf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcfnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">DCF (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_dcf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcffail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcffail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcffail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "dcffail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">HLT OFF</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_hlt;
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltoff_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltoff_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltoff_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltoff_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">HLT ON</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_hlt;
                        if ($datanya) {
                            $hasil = strpos($datanya, "hlton_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hlton_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hlton_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hlton_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">SF6 (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_sf6;
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6nrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6nrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6nrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6nrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">SF6 (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_sf6;
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6fail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6fail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6fail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "sf6fail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">FIR (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fir;
                        if ($datanya) {
                            $hasil = strpos($datanya, "firnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">FIR (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fir;
                        if ($datanya) {
                            $hasil = strpos($datanya, "firfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "firfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">FIS (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fis;
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">FIS (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fis;
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fisfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">FIT (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fit;
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">FIT (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fit;
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "fitfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">FIN (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fin;
                        if ($datanya) {
                            $hasil = strpos($datanya, "finnrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finnrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finnrml_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finnrml_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                    <td width="80">FIN (F)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_fin;
                        if ($datanya) {
                            $hasil = strpos($datanya, "finfail_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finfail_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finfail_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "finfail_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        }
                    ?>
                    </td>
                </tr>
                <tr>
                    <td width="80">COMF (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_comf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "comf_nrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "comf_nrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                    ?>
                    </td>
                    <td width="80">LRUF (N)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->s_lruf;
                        if ($datanya) {
                            $hasil = strpos($datanya, "lruf_nrml_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "lruf_nrml_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                    ?>
                    </td>
                </tr>
            </table>
            <table border="0" cellpadding="3" cellspacing="0">
                <tbody>
                    <tr>
                        <td width="80"></td>
                    </tr>
                    <tr>
                        <td width="80">CONTROL</td>
                    </tr>
                </tbody>
            </table>
            <table border="1" cellpadding="3" cellspacing="0">
                <tr>
                    <td width="80">CB (O)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_cb;
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl_op_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl_op_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl_op_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl_op_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>    
                    </td>
                    <td width="80">CB (C)</td>
                    <td width="180">
                    <?php
                    $datanya = $value->c_cb;
                    if ($datanya) {
                        $hasil = strpos($datanya, "cbctrl_cl_1")+1;
                        if ($hasil) {
                                echo "OK ";
                            }
                    } 
                    if ($datanya) {
                        $hasil = strpos($datanya, "cbctrl_cl_2");
                        if ($hasil) {
                                echo ",NOK ";
                            }
                    } 
                    if ($datanya) {
                        $hasil = strpos($datanya, "cbctrl_cl_3");
                        if ($hasil) {
                                echo ",LOG ";
                            }
                    } 
                    if ($datanya) {
                        $hasil = strpos($datanya, "cbctrl_cl_4");
                        if ($hasil) {
                        echo ",SLD";
                        }
                    } 
                    ?>      
                    </td>
                </tr>
                <tr>
                    <td width="80">CB2 (O)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_cb2;
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_op_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_op_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_op_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_op_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>   
                    </td>
                    <td width="80">CB2 (C)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_cb2;
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_cl_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_cl_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_cl_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "cbctrl2_cl_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>      
                    </td>
                </tr>
                <tr>
                    <td width="80">HLT (OFF)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_hlt;
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_off_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_off_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_off_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_off_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>      
                    </td>
                    <td width="80">HLT (ON)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_hlt;
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_on_1");
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_on_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_on_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "hltctrl_on_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>         
                    </td>
                </tr>
                <tr>
                    <td width="80">RST (ON)</td>
                    <td width="180">
                    <?php
                        $datanya = $value->c_rst;
                        if ($datanya) {
                            $hasil = strpos($datanya, "rrctrl_on_1")+1;
                            if ($hasil) {
                                    echo "OK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "rrctrl_on_2");
                            if ($hasil) {
                                    echo ",NOK ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "rrctrl_on_3");
                            if ($hasil) {
                                    echo ",LOG ";
                                }
                        } 
                        if ($datanya) {
                            $hasil = strpos($datanya, "rrctrl_on_4");
                            if ($hasil) {
                            echo ",SLD";
                            }
                        } 
                    ?>
                    </td>
                    <td width="80"></td>
                    <td width="180"></td>   
                </tr>
            </table>
            <table border="0" cellpadding="4" cellspacing="0">
                <tbody>
                    <tr>
                        <td width="80"></td>
                    </tr>
                    <tr>
                        <td width="80">METERING</td>
                    </tr>
                </tbody>
            </table>
            <table border="1" cellpadding="3" cellspacing="0">
                <tr>
                    <td width="80">Irst (MS)</td>
                    <td width="180"><?=$value->ir_ms?>/<?=$value->is_ms?>/<?=$value->it_ms?>(Ampere)</td>        
                    <td width="80">Irst (RTU)</td>
                    <td width="180"><?=$value->ir_rtu?>/<?=$value->is_rtu?>/<?=$value->it_rtu?>(Ampere)</td>
                </tr>  
                <tr>
                    <td width="80">Vrst (MS)</td>
                    <td width="180"><?=$value->vr_ms?>/<?=$value->vs_ms?>/<?=$value->vt_ms?>(Voltage)</td>        
                    <td width="80">Vrst (RTU)</td>
                    <td width="180"><?=$value->vr_rtu?>/<?=$value->vs_rtu?>/<?=$value->vt_rtu?>(Voltage)</td>
                </tr>
            </table>
            <table border="0" cellpadding="0" cellspacing="0"> 
                <tr>
                    <td width="80"></td>
                    <td width="360"></td>
                </tr>
                <tr>
                    <td width="80">CATATAN</td>
                    <td width="360"> : <?=$value->ketkp?></td>
                </tr>
            </table>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td></td>
                    <td>SURABAYA, <?= date("d-m-Y", strtotime($value->tgl_komisioning))?></td>
                </tr>
            </table>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="260"></td>
                    <td width="260"></td>
                </tr>
                <tr>
                    <td width="260"></td>
                    <td width="260"></td>
                </tr>
                <tr>
                    <td width="260"></td>
                    <td width="260"></td>
                </tr>
                <tr>
                    <td width="260"><?=$value->pelrtu?></td>
                    <td width="260">
                    <?php
                        $pelmaster = [];

                        if ($value->nama_user != null) {
                            array_push($pelmaster, $value->nama_user);
                        }
                        
                        foreach($picmaster as $key => $tbpic) {
                            foreach(explode(",", $value->id_picms) as $pic) {
                                if($tbpic->id_picmaster === $pic) {
                                    array_push($pelmaster, $tbpic->nama_picmaster);
                                }
                            }
                        }

                        echo join(', ', $pelmaster);
                    ?>
                    </td>
                </tr>
            </table>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="260">ENGINEER RTU</td>
                    <td width="260">ENGINEER MS</td>
                </tr>
            </table>
        </div>            
    </body>
</html>
<?php endforeach; ?>