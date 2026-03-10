# Comprehensive PowerShell Cmdlets for Network Troubleshooting

## **Core Network Troubleshooting Cmdlets**

### **1. Basic Connectivity Testing**
```powershell
# Test-NetConnection - Most versatile connectivity tester
Test-NetConnection -ComputerName "google.com" -Port 443
Test-NetConnection -ComputerName "192.168.1.1" -TraceRoute
Test-NetConnection -ComputerName "8.8.8.8" -InformationLevel Detailed

# Ping equivalent
Test-Connection -ComputerName "google.com" -Count 4
Test-Connection -TargetName "192.168.1.1" -Traceroute
```

**Use Case**: When users report "cannot connect to internet" or specific server unreachable.
**Scenario**: User cannot access company intranet server.
```powershell
# Step 1: Check basic connectivity
$result = Test-NetConnection -ComputerName "intranet.company.com" -Port 80
if (-not $result.TcpTestSucceeded) {
    # Step 2: Check DNS resolution
    Resolve-DnsName -Name "intranet.company.com"
    # Step 3: Trace route to identify where connection fails
    Test-NetConnection -ComputerName "intranet.company.com" -TraceRoute
}
```

### **2. DNS Troubleshooting**
```powershell
# Resolve DNS names
Resolve-DnsName -Name "microsoft.com"
Resolve-DnsName -Name "192.168.1.1" -Type PTR  # Reverse DNS lookup

# Clear DNS cache
Clear-DnsClientCache

# Get DNS client configuration
Get-DnsClient
Get-DnsClientServerAddress -InterfaceAlias "Ethernet"
```

**Use Case**: Websites resolve to wrong IP or cannot resolve at all.
**Scenario**: User reports "website not found" errors.
```powershell
# Check if DNS is working
$dnsResult = Resolve-DnsName -Name "google.com" -ErrorAction SilentlyContinue
if (-not $dnsResult) {
    # Try alternative DNS server
    Set-DnsClientServerAddress -InterfaceAlias "Ethernet" -ServerAddresses ("8.8.8.8", "8.8.4.4")
    Clear-DnsClientCache
    # Test again
    Resolve-DnsName -Name "google.com"
}
```

### **3. Network Configuration**
```powershell
# Get network adapter information
Get-NetAdapter
Get-NetAdapter -Name "Ethernet" | Format-List *

# Get IP configuration
Get-NetIPConfiguration
Get-NetIPAddress -InterfaceAlias "Ethernet"
Get-NetRoute -DestinationPrefix "0.0.0.0/0"

# Configure network settings
Set-NetIPAddress -InterfaceAlias "Ethernet" -IPAddress "192.168.1.100" -PrefixLength 24
Set-DnsClientServerAddress -InterfaceAlias "Ethernet" -ServerAddresses @("192.168.1.1", "8.8.8.8")
```

**Use Case**: Network connectivity issues after IP change or network migration.
**Scenario**: Computer cannot obtain IP via DHCP.
```powershell
# Release and renew IP address
ipconfig /release
ipconfig /renew

# PowerShell alternative
Restart-NetAdapter -Name "Ethernet"
# Check new configuration
Get-NetIPConfiguration -InterfaceAlias "Ethernet"
```

### **4. Port and Service Testing**
```powershell
# Test specific ports
Test-NetConnection -ComputerName "smtp.company.com" -Port 25
Test-NetConnection -ComputerName "web.server.com" -Port 443 -InformationLevel Detailed

# Check listening ports
Get-NetTCPConnection -State Listen
Get-NetTCPConnection -LocalPort 80
```

**Use Case**: Application cannot connect to specific service (email, web, database).
**Scenario**: Email client cannot connect to SMTP server.
```powershell
# Test SMTP port
$smtpTest = Test-NetConnection -ComputerName "mail.company.com" -Port 25
if (-not $smtpTest.TcpTestSucceeded) {
    # Check firewall rules
    Get-NetFirewallRule -DisplayName "*SMTP*" | Get-NetFirewallPortFilter
    # Check if Windows Firewall is blocking
    Get-NetFirewallProfile -Profile Domain | Format-List Enabled
}
```

### **5. Network Statistics and Monitoring**
```powershell
# Get network statistics
Get-NetTCPConnection
Get-NetUDPEndpoint
Get-NetStatistics -Protocol TCP

# Real-time monitoring (requires admin)
Get-NetAdapterStatistics -Name "Ethernet"
```

**Use Case**: Slow network performance or suspicious network activity.
**Scenario**: Network bandwidth appears saturated.
```powershell
# Monitor network traffic
while ($true) {
    $stats = Get-NetAdapterStatistics -Name "Ethernet"
    Write-Host "Received: $($stats.ReceivedBytes) bytes | Sent: $($stats.SentBytes) bytes"
    Start-Sleep -Seconds 2
}
```

### **6. Route and Path Analysis**
```powershell
# Trace route
Test-NetConnection -ComputerName "google.com" -TraceRoute

# Get routing table
Get-NetRoute
Get-NetRoute -DestinationPrefix "10.0.0.0/8"

# Find route to specific destination
Find-NetRoute -RemoteIPAddress "8.8.8.8"
```

**Use Case**: Connectivity issues to specific network segments.
**Scenario**: Cannot connect to branch office network.
```powershell
# Trace path to branch office
Test-NetConnection -ComputerName "branch.company.com" -TraceRoute

# Check routing table for specific network
$route = Get-NetRoute -DestinationPrefix "10.10.0.0/16"
if (-not $route) {
    # Add route if missing
    New-NetRoute -DestinationPrefix "10.10.0.0/16" -NextHop "192.168.1.254"
}
```

### **7. Firewall Management**
```powershell
# View firewall rules
Get-NetFirewallRule -Enabled True
Get-NetFirewallRule -DisplayName "*Remote Desktop*"

# Create firewall rule
New-NetFirewallRule -DisplayName "Allow Port 8080" -Direction Inbound -LocalPort 8080 -Protocol TCP -Action Allow

# Enable/disable firewall
Set-NetFirewallProfile -Profile Domain,Public,Private -Enabled False
```

**Use Case**: Blocked connections despite network being up.
**Scenario**: Cannot access web server on custom port.
```powershell
# Check if port is blocked
$rule = Get-NetFirewallRule -DisplayName "*8080*" -ErrorAction SilentlyContinue
if (-not $rule) {
    # Create rule to allow port
    New-NetFirewallRule -DisplayName "HTTP-8080" -Direction Inbound -Protocol TCP -LocalPort 8080 -Action Allow
}
```

### **8. Advanced Network Diagnostics**
```powershell
# Network adapter advanced properties
Get-NetAdapterAdvancedProperty -Name "Ethernet"

# TCP/IP configuration
Get-NetTCPSetting
Get-NetIPv4Protocol

# Quality of Service (QoS)
Get-NetQosPolicy
```

## **Common Troubleshooting Scenarios and Solutions**

### **Scenario 1: Intermittent Network Connectivity**
```powershell
# Comprehensive diagnostic script
function Test-NetworkHealth {
    param([string]$Target = "google.com")
    
    Write-Host "=== Network Health Check ===" -ForegroundColor Cyan
    
    # 1. Test basic connectivity
    Write-Host "`n1. Testing basic connectivity..." -ForegroundColor Yellow
    Test-Connection -ComputerName $Target -Count 4
    
    # 2. Test DNS
    Write-Host "`n2. Testing DNS resolution..." -ForegroundColor Yellow
    Resolve-DnsName -Name $Target -ErrorAction SilentlyContinue
    
    # 3. Check adapter status
    Write-Host "`n3. Checking network adapters..." -ForegroundColor Yellow
    Get-NetAdapter | Where-Object {$_.Status -eq "Up"} | Format-Table Name, Status, LinkSpeed
    
    # 4. Check IP configuration
    Write-Host "`n4. Checking IP configuration..." -ForegroundColor Yellow
    Get-NetIPConfiguration | Format-List InterfaceAlias, IPv4Address, IPv4DefaultGateway
    
    # 5. Trace route
    Write-Host "`n5. Tracing route..." -ForegroundColor Yellow
    Test-NetConnection -ComputerName $Target -TraceRoute
}

Test-NetworkHealth -Target "your-server.com"
```

### **Scenario 2: Slow File Transfers**
```powershell
# Diagnose network performance issues
function Test-NetworkPerformance {
    # Check for packet loss
    $results = 1..10 | ForEach-Object {
        $ping = Test-Connection -ComputerName "8.8.8.8" -Count 1 -Delay 1
        [PSCustomObject]@{
            Time = Get-Date
            Success = if($ping) {$true} else {$false}
        }
    }
    
    $successRate = ($results | Where-Object {$_.Success}).Count / $results.Count * 100
    Write-Host "Packet Success Rate: $successRate%"
    
    # Check MTU issues
    $adapter = Get-NetAdapter -Name "Ethernet"
    Write-Host "MTU Size: $($adapter.MTUSize)"
    
    # Check for duplex mismatches
    Get-NetAdapterAdvancedProperty -Name "Ethernet" | 
        Where-Object {$_.DisplayName -like "*duplex*"} | Format-List
}

Test-NetworkPerformance
```

### **Scenario 3: VPN Connection Issues**
```powershell
# VPN troubleshooting script
function Test-VPNConnection {
    # Check VPN adapters
    $vpnAdapters = Get-NetAdapter | Where-Object {$_.InterfaceDescription -like "*VPN*"}
    if ($vpnAdapters) {
        Write-Host "VPN Adapters Found:" -ForegroundColor Green
        $vpnAdapters | Format-Table Name, Status, InterfaceDescription
    } else {
        Write-Host "No VPN adapters found" -ForegroundColor Red
    }
    
    # Check routes
    Write-Host "`nChecking VPN routes..." -ForegroundColor Yellow
    Get-NetRoute | Where-Object {$_.NextHop -like "*"} | 
        Select-Object DestinationPrefix, NextHop, RouteMetric | Format-Table
    
    # Test connectivity to VPN endpoints
    $vpnServers = @("vpn.company.com", "backup-vpn.company.com")
    foreach ($server in $vpnServers) {
        Write-Host "`nTesting $server..." -ForegroundColor Cyan
        Test-NetConnection -ComputerName $server -Port 443
    }
}

Test-VPNConnection
```

### **Scenario 4: Wireless Network Issues**
```powershell
# Wireless network diagnostics (requires WiFi module)
function Test-WirelessNetwork {
    # List available networks
    netsh wlan show networks
    
    # Show current connection
    netsh wlan show interfaces
    
    # Show wireless profiles
    netsh wlan show profiles
    
    # Reconnect to network
    # netsh wlan disconnect
    # netsh wlan connect name="YourSSID"
}

# Alternative with PowerShell (if WiFi module available)
# Import-Module -Name WiFi
# Get-WiFiAvailableNetwork
```

## **Quick Reference Cheat Sheet**

```powershell
# ONE-LINERS FOR COMMON ISSUES:

# 1. Reset network stack
netsh int ip reset
netsh winsock reset

# 2. Flush DNS and renew IP
Clear-DnsClientCache
ipconfig /release
ipconfig /renew

# 3. Check all listening ports
Get-NetTCPConnection -State Listen | Sort-Object LocalPort | Format-Table

# 4. Find what's using a specific port
Get-Process -Id (Get-NetTCPConnection -LocalPort 8080).OwningProcess

# 5. Test multiple ports at once
@(80, 443, 22, 3389) | ForEach-Object {
    Test-NetConnection -ComputerName "server.com" -Port $_ -InformationLevel Quiet
}

# 6. Monitor network connections in real-time
while($true) { Get-NetTCPConnection -State Established | Measure-Object | Select-Object Count; Start-Sleep -Seconds 2 }
```

## **Best Practices for Network Troubleshooting**

1. **Start Simple**: Always begin with basic connectivity tests
2. **Work Layer by Layer**: 
   - Physical layer (cables, adapters)
   - Network layer (IP configuration)
   - Transport layer (ports, firewalls)
   - Application layer (DNS, services)
3. **Document Changes**: Keep records of any configuration changes
4. **Use Logs**: Check Event Viewer for network-related events
5. **Test from Multiple Points**: Verify if issue is local or widespread

## **Required Modules**
Most cmdlets are in these built-in modules:
```powershell
# Import common network modules
Import-Module NetTCPIP
Import-Module DnsClient
Import-Module NetAdapter
```

This comprehensive guide provides you with practical PowerShell solutions for virtually any network troubleshooting scenario. Remember to run PowerShell as Administrator when modifying network settings or firewall rules.