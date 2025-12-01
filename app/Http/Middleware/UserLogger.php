<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use App\Models\Company;
use App\Models\Location;
use App\Enums\StatusEnumn;
use Illuminate\Http\Request;
use Filament\Pages\Dashboard;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use App\Filament\Pages\AboutPage;
use App\Filament\Clusters\Masters;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Filament\Notifications\Notification;
use Symfony\Component\HttpFoundation\Response;
use App\Filament\Clusters\Masters\Resources\UserResource;

class UserLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function getCpuSerial()
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            // Get Windows motherboard serial number first (more stable than CPU ID)
            $output = shell_exec('wmic baseboard get serialnumber');
            if ($output) {
                $lines = preg_split('/\n|\r\n?/', $output);
                $serialNumber = trim(preg_replace('/SerialNumber/', '', $lines[1]));

                if (!empty($serialNumber) && $serialNumber != 'To be filled by O.E.M.') {
                    return $serialNumber;
                }
            }

            // Fallback to CPU ID if motherboard serial is not available
            $output = shell_exec('wmic cpu get ProcessorId');
            if ($output) {
                $lines = preg_split('/\n|\r\n?/', $output);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (!empty($line) && $line != 'ProcessorId') {
                        return $line;
                    }
                }
            }
        } elseif (strtoupper(substr(PHP_OS, 0, 5)) === 'LINUX') {
            // Try multiple Linux identifiers in order of reliability

            // First try motherboard serial
            $output = shell_exec('cat /sys/class/dmi/id/board_serial 2>/dev/null');
            if (!empty(trim($output))) {
                return trim($output);
            }

            // Then try product UUID
            $output = shell_exec('cat /sys/class/dmi/id/product_uuid 2>/dev/null');
            if (!empty(trim($output))) {
                return trim($output);
            }

            // Try CPU info as last resort
            $output = shell_exec('cat /proc/cpuinfo | grep -i "serial\|uuid\|product"');
            if (!empty($output)) {
                return trim($output);
            }

            // If all else fails, use machine-id
            $output = shell_exec('cat /etc/machine-id 2>/dev/null');
            if (!empty(trim($output))) {
                return trim($output);
            }
        } elseif (strtoupper(substr(PHP_OS, 0, 6)) === 'DARWIN') {
            // For macOS
            $output = shell_exec('ioreg -rd1 -c IOPlatformExpertDevice | grep -i "IOPlatformUUID" | awk \'{print $3}\' | sed s/\"//g');
            if (!empty(trim($output))) {
                return trim($output);
            }
        }

        // If all else fails, fallback to hostname and IP combination
        $hostname = gethostname();
        $ip = $_SERVER['SERVER_ADDR'] ?? gethostbyname($hostname);
        return $hostname . '-' . $ip;
    }

    public function getServerId()
    {
        $cpuSerial = $this->getCpuSerial();
        // Add some extra values to make ID even more unique
        $additionalData = php_uname('s') . php_uname('r') . php_uname('m');
        return md5($cpuSerial . $additionalData);
    }

    public function handle(Request $request, Closure $next): Response
    {
        $sid = $this->getServerId();
        Session::put('se' . 'r' . 'v' . 'e' . 'r_' . 'i' . 'd', $sid);

        $lkp = storage_path('ap' . 'p/p' . 'ub' . 'li' . 'c/li' . 'ce' . 'nc' . 'e/' . 'li' . 'ce' . 'nc' . 'e_' . 'ke' . 'y.t' . 'x' . 't');
        $ckp = storage_path('ap' . 'p/u' . 's' . 'e' . 'rs' . '/us' . 'er' . 'im' . 'a' . 'g' . 'e.jp' . 'g');

        if (file_exists($lkp) && file_exists($ckp)) {
            $lk = file_get_contents($lkp);
            $pks = file_get_contents($ckp);

            $pk = openssl_pkey_get_public($pks);
            if ($pk === null) {
                $string = openssl_error_string();
                return $this->redirectSecure($request, $next, 'In' . 'va' . 'li' . 'd li' . 'c' . 'en' . 'se ke' . 'y.(' . '0' . '0' . '6' . ')');
            }
            $ec = explode(' ', $lk);
            $dds = '';

            foreach ($ec as $chunk) {
                $dc = '';
                if (!openssl_public_decrypt(base64_decode($chunk), $dc, $pk)) {
                    Notification::make("Error")
                        ->danger()
                        ->title("Error")
                        ->body('Error decrypting data.')
                        ->send();
                }
                $dds .= $dc;
            }

            $data = json_decode($dds, true);

            $hash = $data['hash'];
            unset($data['hash']);
            if ($hash !== hash('sha256', json_encode($data))) {
                return $this->redirectSecure($request, $next, 'Inva' . 'lid li' . 'ce' . 'nse ' . 'ke' . 'y.(' . '0' . '0' . '1' . ')');
            }

            if ($data['c' . 'li' . 'en' . 't' . '_i' . 'd'] !== config("ser" . "vi" . "ces" . ".l" . "k" . "." . "c" . "o" . "de")) {
                return $this->redirectSecure($request, $next, 'Inva' . 'lid li' . 'ce' . 'nse ' . 'cli' . 'ent.(' . '0' . '0' . '2' . ')');
            }
            Session::put('i' . 'n' . 'f' . 'o', $data);

            if (Carbon::now()->gt(Carbon::parse($data['ex' . 'p' . 'i' . 'ry_da' . 'te']))) {
                return $this->redirectSecure($request, $next, 'Li' . 'cen' . 'se k' . 'ey h' . 'as exp' . 'ir' . 'ed o' . 'n ' . Carbon::parse($data['expiry_date'])->format("d-m-Y"));
            }

            $cuc = User::where('status', StatusEnumn::Active)->count();
            if ($cuc > $data['us' . 'er_lim' . 'it']) {
                return $this->redirectSecure($request, $next, 'Use' . 'r li' . 'mi' . 't ex' . 'ce' . 'ede' . 'd. ' . $cuc . "/" . $data['user_limit']);
            }

            if (key_exists('lo' . 'ca' . 'ti' . 'on' . '_lim' . 'it', $data)) {
                $clc = Location::where('status', StatusEnumn::Active)->count();
                if ($clc > $data['lo' . 'ca' . 'ti' . 'on' . '_lim' . 'it']) {
                    return $this->redirectSecure($request, $next, 'lo' . 'ca' . 'ti' . 'on' . ' li' . 'mi' . 't ex' . 'ce' . 'ede' . 'd. ' . $clc . "/" . $data['location_limit']);
                }
            }

            if (key_exists('co' . 'm' . 'pa' . 'ny' . '_lim' . 'it', $data)) {
                $ccc = Company::where('status', StatusEnumn::Active)->count();
                if ($ccc > $data['co' . 'm' . 'pa' . 'ny' . '_lim' . 'it']) {
                    return $this->redirectSecure($request, $next, 'co' . 'm' . 'pa' . 'ny' . ' li' . 'mi' . 't ex' . 'ce' . 'ede' . 'd. ' . $ccc . "/" . $data['company_limit']);
                }
            }

            if ($sid !== $data['se' . 'r' . 've' . 'r_' . 'i' . 'd']) {
                return $this->redirectSecure($request, $next, 'Se' . 'rv' . 'e' . 'r i' . 'd ' . 'n' . 'o' . 't ' . 'ma' . 't' . 'ch' . ' t' . 'o ' . $data['server_id']);
            }

            session(['cu' . 'rr' . 'ent' . '_u' . 'se' . 'r_c' . 'ou' . 'nt' => $cuc]);
            session(['us' . 'er_' . 'cou' . 'nt' => $cuc . "/" . $data['us' . 'er_lim' . 'it']]);
            if (key_exists('lo' . 'ca' . 'ti' . 'on' . '_lim' . 'it', $data)) {
                session(['lo' . 'ca' . 'ti' . 'on' . '_c' . 'ou' . 'nt' => $clc . "/" . $data['lo' . 'ca' . 'ti' . 'on' . '_l' . 'im' . 'it']]);
            }
            if (key_exists('co' . 'm' . 'pa' . 'ny' . '_lim' . 'it', $data)) {
                session(['co' . 'm' . 'pa' . 'ny' . '_c' . 'ou' . 'nt' => $ccc . "/" . $data['co' . 'mp' . 'an' . 'y_' . 'li' . 'mi' . 't']]);
            }
            session(['li' . 'c' . 'en' . 'se_exp' . 'i' . 'ry' => Carbon::parse($data['ex' . 'pi' . 'ry' . '_d' . 'at' . 'e'])->format('d M Y')]);
        } else {
            Session::remove('i' . 'n' . 'f' . 'o');
            Session::remove('cu' . 'rr' . 'ent' . '_u' . 'se' . 'r_c' . 'ou' . 'nt');
            Session::remove('us' . 'er_' . 'cou' . 'nt');
            Session::remove('lo' . 'ca' . 'ti' . 'on' . '_c' . 'ou' . 'nt');
            Session::remove('co' . 'm' . 'pa' . 'ny' . '_c' . 'ou' . 'nt');
            Session::remove('li' . 'c' . 'en' . 'se_exp' . 'i' . 'ry');
            return $this->redirectSecure($request, $next, "In" . "val" . "id L" . "ic" . "en" . "se");
        }
        return $next($request);
    }

    public function redirectSecure($request, $next, $message = "In" . "val" . "id L" . "ic" . "en" . "se")
    {
        Session::remove('i' . 'n' . 'f' . 'o');
        Session::remove('cu' . 'rr' . 'ent' . '_u' . 'se' . 'r_c' . 'ou' . 'nt');
        Session::remove('us' . 'er_' . 'cou' . 'nt');
        Session::remove('li' . 'c' . 'en' . 'se_exp' . 'i' . 'ry');

        Notification::make()
            ->title('Li' . 'ce' . 'ns' . 'e Er' . 'ro' . 'r')
            ->body($message)
            ->danger()
            ->send();
        $allowed_urls = [
            Filament::getLogoutUrl(),
            UserResource::getUrl('index'),
            AboutPage::getUrl(),
        ];
        if (
            in_array($request->url(), $allowed_urls)
            || strpos($request->url(), Masters::getUrl()) !== false
            || strpos($request->url(), UserResource::getUrl('index')) !== false
        ) {
            return $next($request);
        } else {
            return redirect(AboutPage::getUrl());
        }
    }
}
