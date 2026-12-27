
targetScope = 'resourceGroup'

// App Service Plan
resource appServicePlan 'Microsoft.Web/serverfarms@2023-12-01' existing = {
  name: 'ASP-rgk13kirimcepat-8279'
}

// App Service
resource appService 'Microsoft.Web/sites@2023-12-01' existing = {
  name: 'app-k13-kirimcepat'
}

// Docker Container
resource dockerContainer 'Microsoft.Web/sites/sitecontainers@2024-11-01' existing = {
  parent: appService
  name: 'main'
}

// MySQL Flexible Server
resource mysqlServer 'Microsoft.DBforMySQL/flexibleServers@2023-12-30' existing = {
  name: 'dbk13-kirimcepat'
}

// Database
resource mysqlDatabase 'Microsoft.DBforMySQL/flexibleServers/databases@2023-12-30' existing = {
  parent: mysqlServer
  name: 'kirimcepet'
}

// Firewall Rule
resource mysqlFirewall 'Microsoft.DBforMySQL/flexibleServers/firewallRules@2023-12-30' existing = {
  parent: mysqlServer
  name: 'AllowAllAzureServicesAndResourcesWithinAzureIps_2026-12-27_15-56-30'
}

// Output informasi infrastruktur
output appServiceName string = appService.name
output appServiceUrl string = appService.properties.defaultHostName
output appServicePlanName string = appServicePlan.name
output dockerImageName string = dockerContainer.properties.image
output mysqlServerName string = mysqlServer.name
output mysqlDatabaseName string = mysqlDatabase.name
output firewallRuleName string = mysqlFirewall.name
